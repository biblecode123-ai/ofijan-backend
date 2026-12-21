<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Resources\Ads\AgreementResource;
use App\Http\Resources\Ads\CampaignResource;
use App\Http\Resources\Ads\PaymentResource;
use App\Models\AdAgreement;
use App\Models\AdAgreementPayment;
use App\Models\Advertiser;
use App\Services\Ads\AdAuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AgreementController extends AdsAdminController
{
    private const WITH = ['advertiser', 'approver'];

    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'search' => 'nullable|string|max:191',
            'agreement_status' => ['nullable', Rule::in(AdAgreement::STATUSES)],
            'payment_status' => ['nullable', Rule::in(AdAgreement::PAYMENT_STATUSES)],
            'advertiser_id' => 'nullable|integer',
        ]);

        $query = AdAgreement::query()->with(self::WITH)->withCount('campaigns');
        if ($search = trim((string) $request->query('search'))) {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function ($q) use ($like) {
                $q->where('agreement_number', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhereHas('advertiser', fn ($a) => $a->where('company_name', 'like', $like));
            });
        }
        foreach (['agreement_status', 'payment_status', 'advertiser_id'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->query($filter));
            }
        }
        $query->orderByDesc('id');

        return $this->paginatedResource($query->paginate($this->perPage($request)), AgreementResource::class);
    }

    private function rules(bool $creating, ?AdAgreement $agreement = null): array
    {
        $req = $creating ? 'required' : 'sometimes|required';

        return [
            'advertiser_id' => [$creating ? 'required' : 'sometimes', 'integer', Rule::exists('advertisers', 'id')->whereNull('deleted_at')],
            'agreement_number' => ['nullable', 'string', 'max:50', Rule::unique('ad_agreements', 'agreement_number')->ignore($agreement?->id)],
            'title' => $req.'|string|max:191',
            'description' => 'nullable|string|max:20000',
            'total_amount' => $req.'|numeric|min:0|max:999999999999',
            'currency' => 'nullable|string|size:3|alpha',
            'start_date' => $req.'|date',
            'end_date' => $req.'|date|after_or_equal:start_date',
            'payment_terms' => 'nullable|string|max:5000',
            'channels' => 'nullable|array',
            'channels.*' => Rule::in(['website', 'android']),
            'placement_keys' => 'nullable|array',
            'placement_keys.*' => 'string|max:64',
            'target_audience' => 'nullable|string|max:5000',
            'deliverables' => 'nullable|string|max:10000',
            'special_conditions' => 'nullable|string|max:10000',
            'internal_notes' => 'nullable|string|max:10000',
            'allow_exclusive' => 'nullable|boolean',
            'agreement_status' => ['nullable', Rule::in($creating ? ['draft', 'pending'] : AdAgreement::SETTABLE_STATUSES)],
            'payment_status' => ['nullable', Rule::in(AdAgreement::PAYMENT_STATUSES)],
        ];
    }

    public static function nextNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "OFJ-AD-{$year}-";
        $last = AdAgreement::withTrashed()->where('agreement_number', 'like', $prefix.'%')
            ->orderByDesc('agreement_number')->lockForUpdate()->value('agreement_number');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        do {
            $number = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (AdAgreement::withTrashed()->where('agreement_number', $number)->exists());

        return $number;
    }

    public function store(Request $request): JsonResponse
    {
        $this->normaliseBooleans($request, ['allow_exclusive']);
        $data = $request->validate($this->rules(true));
        $advertiser = Advertiser::findOrFail($data['advertiser_id']);
        if ($advertiser->status === 'archived') {
            return $this->validationErrorResponse(['advertiser_id' => ['The advertiser is archived.']]);
        }

        $agreement = DB::transaction(function () use ($data, $request) {
            $data['agreement_number'] = trim((string) ($data['agreement_number'] ?? '')) ?: self::nextNumber();
            $data['currency'] = strtoupper($data['currency'] ?? 'ETB');
            $data['agreement_status'] = $data['agreement_status'] ?? 'draft';
            $manual = in_array($data['payment_status'] ?? null, AdAgreement::MANUAL_PAYMENT_STATUSES, true);
            $data['payment_status'] = $manual ? $data['payment_status'] : 'unpaid';
            $data['allow_exclusive'] = (bool) ($data['allow_exclusive'] ?? false);
            $data['created_by'] = $request->user()->id;
            $agreement = AdAgreement::create($data);
            $agreement->refreshPaymentStatus();
            AdAuditLogger::log('created', 'agreement', $agreement->id, [
                'agreement_number' => $agreement->agreement_number,
                'total_amount' => $agreement->total_amount,
                'currency' => $agreement->currency,
            ]);

            return $agreement;
        });

        return $this->createdResponse($this->present($agreement), 'Agreement created');
    }

    private function present(AdAgreement $agreement): array
    {
        return (new AgreementResource($agreement->fresh(self::WITH)->loadCount('campaigns')))->resolve();
    }

    public function show(int $id): JsonResponse
    {
        $agreement = AdAgreement::with(self::WITH)->withCount('campaigns')->findOrFail($id);
        $data = (new AgreementResource($agreement))->resolve();
        $data['payments'] = $agreement->payments()->with('recorder')->get()->map(fn ($p) => (new PaymentResource($p))->resolve())->values();
        $data['campaigns'] = $agreement->campaigns()
            ->with(['advertiser', 'agreement', 'campaignPlacements.placement', 'targeting', 'approver', 'overrider', 'creator'])
            ->withCount(['creatives', 'creatives as approved_creatives_count' => fn ($q) => $q->where('creative_status', 'approved')])
            ->orderByDesc('id')->get()->map(fn ($c) => (new CampaignResource($c))->resolve())->values();
        $paid = $agreement->amountPaid();
        $data['amount_paid'] = number_format($paid, 2, '.', '');
        $data['balance_due'] = number_format(max(0, (float) $agreement->total_amount - $paid), 2, '.', '');

        return $this->successResponse($data);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $agreement = AdAgreement::findOrFail($id);
        $this->normaliseBooleans($request, ['allow_exclusive']);
        $data = $request->validate($this->rules(false, $agreement));
        if (array_key_exists('agreement_number', $data) && trim((string) $data['agreement_number']) === '') {
            unset($data['agreement_number']);
        }
        if (isset($data['currency'])) {
            $data['currency'] = strtoupper($data['currency']);
        }
        // payment_status is computed; only refunded/cancelled may be set by hand
        // (or cleared back to computed by sending unpaid/partially_paid/paid).
        $paymentStatus = $data['payment_status'] ?? null;
        unset($data['payment_status']);
        if (isset($data['agreement_status']) && $data['agreement_status'] !== $agreement->agreement_status
            && in_array($agreement->agreement_status, ['approved', 'active'], true) && in_array($data['agreement_status'], ['draft', 'pending'], true)) {
            // Moving an approved agreement back clears the approval.
            $data['approved_by'] = null;
            $data['approved_at'] = null;
        }

        $original = $agreement->getAttributes();
        DB::transaction(function () use ($agreement, $data, $paymentStatus, $original) {
            $agreement->fill($data);
            if ($paymentStatus !== null) {
                $agreement->payment_status = $paymentStatus;
                if (! in_array($paymentStatus, AdAgreement::MANUAL_PAYMENT_STATUSES, true)) {
                    $agreement->payment_status = 'unpaid';
                    $agreement->payment_status = $agreement->computePaymentStatus();
                }
            } elseif (! in_array($agreement->payment_status, AdAgreement::MANUAL_PAYMENT_STATUSES, true)) {
                $agreement->payment_status = $agreement->computePaymentStatus();
            }
            $agreement->save();
            AdAuditLogger::log('updated', 'agreement', $agreement->id, AdAuditLogger::diff($agreement, $original));
        });

        return $this->successResponse($this->present($agreement), 'Agreement updated');
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $agreement = AdAgreement::findOrFail($id);
        if (! in_array($agreement->agreement_status, ['draft', 'pending'], true)) {
            return $this->validationErrorResponse(
                ['agreement_status' => ["An agreement that is {$agreement->agreement_status} can't be approved."]],
                "An agreement that is {$agreement->agreement_status} can't be approved."
            );
        }
        $from = $agreement->agreement_status;
        $agreement->update([
            'agreement_status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);
        AdAuditLogger::log('approved', 'agreement', $agreement->id, ['agreement_status' => ['from' => $from, 'to' => 'approved']], $request->input('notes'));

        return $this->successResponse($this->present($agreement), 'Agreement approved');
    }

    public function status(Request $request, int $id): JsonResponse
    {
        $agreement = AdAgreement::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', Rule::in(AdAgreement::SETTABLE_STATUSES)],
            'reason' => 'nullable|string|max:2000',
        ]);
        if ($data['status'] === 'active' && ! in_array($agreement->agreement_status, ['approved', 'active'], true)) {
            return $this->validationErrorResponse(['status' => ['Approve the agreement before making it active.']], 'Approve the agreement before making it active.');
        }
        $from = $agreement->agreement_status;
        $changes = ['agreement_status' => $data['status'], 'status_reason' => $data['reason'] ?? null];
        if (in_array($data['status'], ['draft', 'pending'], true)) {
            $changes['approved_by'] = null;
            $changes['approved_at'] = null;
        }
        $agreement->update($changes);
        AdAuditLogger::log('status_changed', 'agreement', $agreement->id, ['agreement_status' => ['from' => $from, 'to' => $data['status']]], $data['reason'] ?? null);

        return $this->successResponse($this->present($agreement), 'Agreement status updated');
    }

    public function uploadContract(Request $request, int $id): JsonResponse
    {
        $agreement = AdAgreement::findOrFail($id);
        $request->validate(['contract' => array_merge(['required'], $this->documentRules((int) config('ads.uploads.contract_max_kb', 10240)))]);
        $file = $request->file('contract');
        $previous = $agreement->contract_original_name;
        $agreement->update([
            'contract_path' => $this->storeUpload($file, 'ads/contracts/'.$agreement->id, $this->privateDisk()),
            'contract_original_name' => substr($file->getClientOriginalName(), 0, 191),
            'contract_mime' => $file->getMimeType(),
        ]);
        AdAuditLogger::log('contract_uploaded', 'agreement', $agreement->id, [
            'contract_file_name' => ['from' => $previous, 'to' => $agreement->contract_original_name],
        ]);

        return $this->successResponse($this->present($agreement), 'Contract uploaded');
    }

    public function downloadContract(int $id)
    {
        $agreement = AdAgreement::findOrFail($id);

        return $this->downloadPrivate($agreement->contract_path, $agreement->contract_original_name);
    }

    public function payments(int $id): JsonResponse
    {
        $agreement = AdAgreement::findOrFail($id);

        return $this->successResponse(
            $agreement->payments()->with('recorder')->get()->map(fn ($p) => (new PaymentResource($p))->resolve())->values()
        );
    }

    public function storePayment(Request $request, int $id): JsonResponse
    {
        $agreement = AdAgreement::findOrFail($id);
        $data = $request->validate([
            'amount_due' => 'nullable|numeric|min:0|max:999999999999',
            'amount_paid' => 'required|numeric|min:0|max:999999999999',
            'currency' => 'nullable|string|size:3|alpha',
            'payment_date' => 'required|date',
            'payment_reference' => 'nullable|string|max:191',
            'payment_method' => 'nullable|string|max:100',
            'internal_notes' => 'nullable|string|max:5000',
            'receipt' => array_merge(['nullable'], $this->documentRules((int) config('ads.uploads.receipt_max_kb', 10240))),
        ]);
        unset($data['receipt']);
        $data['currency'] = strtoupper($data['currency'] ?? $agreement->currency ?? 'ETB');
        $data['recorded_by'] = $request->user()->id;

        $payment = DB::transaction(function () use ($agreement, $data, $request) {
            $payment = $agreement->payments()->create($data);
            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $payment->update([
                    'receipt_path' => $this->storeUpload($file, 'ads/receipts/'.$agreement->id, $this->privateDisk()),
                    'receipt_original_name' => substr($file->getClientOriginalName(), 0, 191),
                    'receipt_mime' => $file->getMimeType(),
                ]);
            }
            $before = $agreement->payment_status;
            $agreement->refreshPaymentStatus();
            AdAuditLogger::log('payment_recorded', 'payment', $payment->id, [
                'agreement_id' => $agreement->id,
                'amount_paid' => $payment->amount_paid,
                'currency' => $payment->currency,
                'payment_status' => ['from' => $before, 'to' => $agreement->payment_status],
            ]);

            return $payment;
        });

        return $this->createdResponse((new PaymentResource($payment->fresh('recorder')))->resolve(), 'Payment recorded');
    }

    public function downloadReceipt(int $payment)
    {
        $model = AdAgreementPayment::findOrFail($payment);

        return $this->downloadPrivate($model->receipt_path, $model->receipt_original_name);
    }
}
