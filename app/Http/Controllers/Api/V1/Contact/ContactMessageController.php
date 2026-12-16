<?php

namespace App\Http\Controllers\Api\V1\Contact;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\ContactMessage;
use App\Notifications\ContactMessageReceivedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;

/**
 * Public "Contact us" form. Anyone may send a message; a signed-in sender's
 * user id is attached when a Sanctum token comes with the request.
 */
class ContactMessageController extends BaseController
{
    /**
     * Hidden form field that people never see or fill. Anything in it means
     * a bot filled the form: we answer exactly as for a real message and
     * store nothing.
     */
    public const HONEYPOT_FIELD = 'website';

    private const RECEIVED_MESSAGE = 'Thanks, your message has been received. We usually reply within 24 hours.';

    public function store(Request $request): JsonResponse
    {
        $honeypot = $request->input(self::HONEYPOT_FIELD);
        if (is_array($honeypot) || trim((string) $honeypot) !== '') {
            return $this->successResponse(null, self::RECEIVED_MESSAGE, 201);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:190',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|min:10|max:5000',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $data = $validator->validated();
        $user = $request->user('sanctum');
        $userAgent = (string) $request->userAgent();

        $contactMessage = ContactMessage::create([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'subject' => isset($data['subject']) && trim($data['subject']) !== '' ? trim($data['subject']) : null,
            'message' => trim($data['message']),
            'user_id' => $user?->id,
            'ip_hash' => ContactMessage::hashIp($request->ip()),
            'user_agent' => $userAgent !== '' ? mb_substr($userAgent, 0, 255) : null,
        ]);

        $this->notifySupport($contactMessage);

        return $this->successResponse(null, self::RECEIVED_MESSAGE, 201);
    }

    /**
     * Admin: list contact messages, newest first. Optional ?status=new|handled.
     */
    public function index(Request $request): JsonResponse
    {
        $query = ContactMessage::query()->orderByDesc('created_at')->orderByDesc('id');

        $status = $request->query('status');
        if (is_string($status) && in_array($status, ContactMessage::STATUSES, true)) {
            $query->status($status);
        }

        return $this->paginatedResponse(
            $query->paginate(ContactMessage::perPage($request->query('per_page')))
        );
    }

    /**
     * Admin: mark one message as handled.
     */
    public function markHandled(int $id): JsonResponse
    {
        $contactMessage = ContactMessage::find($id);
        if (! $contactMessage) {
            return $this->notFoundResponse('Contact message not found');
        }

        $contactMessage->markHandled();

        return $this->successResponse($contactMessage->fresh(), 'Contact message marked as handled');
    }

    /**
     * Email support when CONTACT_NOTIFY_EMAIL is configured. The message is
     * already stored, so a mail or queue failure never fails the request.
     */
    private function notifySupport(ContactMessage $contactMessage): void
    {
        $address = config('mail.contact.notify_address');
        if (! is_string($address) || ! filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Notification::route('mail', $address)
                ->notify(new ContactMessageReceivedNotification($contactMessage));
        } catch (\Throwable $e) {
            Log::warning('Contact message notification failed', [
                'contact_message_id' => $contactMessage->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
