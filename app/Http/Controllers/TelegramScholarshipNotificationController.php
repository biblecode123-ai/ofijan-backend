<?php

namespace App\Http\Controllers;

use App\Http\Resources\TelegramScholarshipNotificationResource;
use App\Models\TelegramScholarshipNotification;
use App\Models\User;
use App\Models\Scholarship;
use App\Models\ScholarshipType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TelegramScholarshipNotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $notifications = TelegramScholarshipNotification::with(['scholarship', 'scholarshipType', 'sentBy'])->orderBy('created_at', 'desc')->paginate(10);
        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'scholarship_id' => 'required|exists:scholarships,id',
            'scholarship_type_id' => 'nullable|exists:scholarship_types,id',
            'notification_type' => 'required|in:new_scholarship,deadline_reminder,deadline_alert,application_reminder,status_update,promotional',
            'message_template' => 'required|string|max:2000',
            'custom_message' => 'nullable|string|max:2000',
            'target_audience' => 'required|in:all,subscribed,specific_users,by_preference,by_type',
            'target_users' => 'nullable|array',
            'target_user_ids' => 'nullable|array',
            'send_immediately' => 'boolean',
            'scheduled_at' => 'nullable|date|after:now',
            'priority' => 'nullable|in:low,normal,high,urgent',
            'include_scholarship_details' => 'boolean',
            'include_deadline_info' => 'boolean',
            'include_application_link' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validate target users if specific_users is selected
        if ($request->target_audience === 'specific_users' && empty($request->target_user_ids)) {
            return response()->json(['errors' => ['target_user_ids is required when target_audience is specific_users']], 422);
        }

        $notification = TelegramScholarshipNotification::create($request->all());
        return new TelegramScholarshipNotificationResource($notification);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function show($notification)
    {
        $notification = TelegramScholarshipNotification::with(['scholarship', 'scholarshipType', 'sentBy'])->findOrFail($notification);
        return new TelegramScholarshipNotificationResource($notification);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $notification)
    {
        $validator = Validator::make($request->all(), [
            'scholarship_id' => 'sometimes|required|exists:scholarships,id',
            'scholarship_type_id' => 'nullable|exists:scholarship_types,id',
            'notification_type' => 'sometimes|required|in:new_scholarship,deadline_reminder,deadline_alert,application_reminder,status_update,promotional',
            'message_template' => 'sometimes|required|string|max:2000',
            'custom_message' => 'nullable|string|max:2000',
            'target_audience' => 'sometimes|required|in:all,subscribed,specific_users,by_preference,by_type',
            'target_users' => 'nullable|array',
            'target_user_ids' => 'nullable|array',
            'send_immediately' => 'boolean',
            'scheduled_at' => 'nullable|date|after:now',
            'priority' => 'nullable|in:low,normal,high,urgent',
            'include_scholarship_details' => 'boolean',
            'include_deadline_info' => 'boolean',
            'include_application_link' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validate target users if specific_users is selected
        if ($request->has('target_audience') && $request->target_audience === 'specific_users' && empty($request->target_user_ids)) {
            return response()->json(['errors' => ['target_user_ids is required when target_audience is specific_users']], 422);
        }

        $notification = TelegramScholarshipNotification::findOrFail($notification);
        $notification->update($request->all());
        
        return new TelegramScholarshipNotificationResource($notification);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function destroy($notification)
    {
        $notification = TelegramScholarshipNotification::findOrFail($notification);
        $notification->delete();

        return response()->json(['message' => 'Telegram scholarship notification deleted successfully']);
    }

    /**
     * Get notifications by scholarship.
     *
     * @param  int  $scholarshipId
     * @return \Illuminate\Http\Response
     */
    public function getByScholarship($scholarshipId)
    {
        $validator = Validator::make(['scholarship_id' => $scholarshipId], [
            'scholarship_id' => 'required|exists:scholarships,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notifications = TelegramScholarshipNotification::where('scholarship_id', $scholarshipId)
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Get notifications by scholarship type.
     *
     * @param  int  $typeId
     * @return \Illuminate\Http\Response
     */
    public function getByScholarshipType($typeId)
    {
        $validator = Validator::make(['scholarship_type_id' => $typeId], [
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notifications = TelegramScholarshipNotification::where('scholarship_type_id', $typeId)
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Get notifications by type.
     *
     * @param  string  $notificationType
     * @return \Illuminate\Http\Response
     */
    public function getByNotificationType($notificationType)
    {
        $validator = Validator::make(['notification_type' => $notificationType], [
            'notification_type' => 'required|in:new_scholarship,deadline_reminder,deadline_alert,application_reminder,status_update,promotional',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notifications = TelegramScholarshipNotification::where('notification_type', $notificationType)
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Get notifications by priority.
     *
     * @param  string  $priority
     * @return \Illuminate\Http\Response
     */
    public function getByPriority($priority)
    {
        $validator = Validator::make(['priority' => $priority], [
            'priority' => 'required|in:low,normal,high,urgent',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notifications = TelegramScholarshipNotification::where('priority', $priority)
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Get sent notifications.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSent()
    {
        $notifications = TelegramScholarshipNotification::whereNotNull('sent_at')
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('sent_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Get scheduled notifications.
     *
     * @return \Illuminate\Http\Response
     */
    public function getScheduled()
    {
        $notifications = TelegramScholarshipNotification::whereNotNull('scheduled_at')
            ->where('scheduled_at', '>', now())
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('scheduled_at', 'asc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Get failed notifications.
     *
     * @return \Illuminate\Http\Response
     */
    public function getFailed()
    {
        $notifications = TelegramScholarshipNotification::where('status', 'failed')
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Search notifications.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notifications = TelegramScholarshipNotification::where('message_template', 'like', '%' . $request->query . '%')
            ->orWhere('custom_message', 'like', '%' . $request->query . '%')
            ->orWhereHas('scholarship', function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->query . '%')
                    ->orWhere('description', 'like', '%' . $request->query . '%');
            })
            ->orWhereHas('scholarshipType', function ($query) use ($request) {
                $query->where('type_name', 'like', '%' . $request->query . '%');
            })
            ->orWhereHas('sentBy', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->query . '%')
                    ->orWhere('email', 'like', '%' . $request->query . '%');
            })
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }

    /**
     * Get notification statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalNotifications = TelegramScholarshipNotification::count();
        $sentNotifications = TelegramScholarshipNotification::whereNotNull('sent_at')->count();
        $scheduledNotifications = TelegramScholarshipNotification::whereNotNull('scheduled_at')->where('scheduled_at', '>', now())->count();
        $failedNotifications = TelegramScholarshipNotification::where('status', 'failed')->count();

        $notificationsByType = TelegramScholarshipNotification::select('notification_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('notification_type')
            ->paginate(10);

        $notificationsByPriority = TelegramScholarshipNotification::select('priority')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('priority')
            ->paginate(10);

        $notificationsByAudience = TelegramScholarshipNotification::select('target_audience')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('target_audience')
            ->paginate(10);

        $notificationsBySender = TelegramScholarshipNotification::select('sent_by')
            ->selectRaw('COUNT(*) as count')
            ->with(['sentBy:id,name'])
            ->groupBy('sent_by')
            ->limit(10)
            ->paginate(10);

        $recentNotifications = TelegramScholarshipNotification::with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->paginate(10);

        return response()->json([
            'overview' => [
                'total_notifications' => $totalNotifications,
                'sent_notifications' => $sentNotifications,
                'scheduled_notifications' => $scheduledNotifications,
                'failed_notifications' => $failedNotifications,
            ],
            'notifications_by_type' => $notificationsByType,
            'notifications_by_priority' => $notificationsByPriority,
            'notifications_by_audience' => $notificationsByAudience,
            'top_senders_by_notifications' => $notificationsBySender,
            'recent_notifications' => TelegramScholarshipNotificationResource::collection($recentNotifications),
        ]);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalNotifications = TelegramScholarshipNotification::count();
        $todayNotifications = TelegramScholarshipNotification::whereDate('created_at', today())->count();
        $sentToday = TelegramScholarshipNotification::whereDate('sent_at', today())->count();
        $scheduledToday = TelegramScholarshipNotification::whereDate('scheduled_at', today())->count();
        
        $notificationsByType = TelegramScholarshipNotification::select('notification_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('notification_type')
            ->paginate(10);

        $recentNotifications = TelegramScholarshipNotification::with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->paginate(10);

        $upcomingNotifications = TelegramScholarshipNotification::whereNotNull('scheduled_at')
            ->where('scheduled_at', '>', now())
            ->where('scheduled_at', '<=', now()->addDays(7))
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('scheduled_at', 'asc')
            ->limit(5)
            ->paginate(10);

        return response()->json([
            'overview' => [
                'total_notifications' => $totalNotifications,
                'today_notifications' => $todayNotifications,
                'sent_today' => $sentToday,
                'scheduled_today' => $scheduledToday,
            ],
            'notifications_by_type' => $notificationsByType,
            'recent_notifications' => TelegramScholarshipNotificationResource::collection($recentNotifications),
            'upcoming_notifications' => TelegramScholarshipNotificationResource::collection($upcomingNotifications),
        ]);
    }

    /**
     * Send a notification immediately.
     *
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function sendNotification($notification)
    {
        $validator = Validator::make(['id' => $notification], [
            'id' => 'required|exists:telegram_scholarship_notifications,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notification = TelegramScholarshipNotification::findOrFail($notification);

        if ($notification->sent_at) {
            return response()->json(['errors' => ['Notification has already been sent']], 422);
        }

        // In a real implementation, this would integrate with Telegram API
        // For now, we'll just mark it as sent
        $notification->sent_at = now();
        $notification->status = 'sent';
        $notification->save();

        return response()->json([
            'message' => 'Notification sent successfully',
            'notification' => new TelegramScholarshipNotificationResource($notification)
        ]);
    }

    /**
     * Schedule notification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function scheduleNotification(Request $request, $notification)
    {
        $validator = Validator::make(array_merge($request->all(), ['id' => $notification]), [
            'id' => 'required|exists:telegram_scholarship_notifications,id',
            'scheduled_at' => 'required|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notification = TelegramScholarshipNotification::findOrFail($notification);

        if ($notification->sent_at) {
            return response()->json(['errors' => ['Cannot schedule a notification that has already been sent']], 422);
        }

        $notification->scheduled_at = $request->scheduled_at;
        $notification->save();

        return response()->json([
            'message' => 'Notification scheduled successfully',
            'notification' => new TelegramScholarshipNotificationResource($notification)
        ]);
    }

    /**
     * Cancel scheduled notification.
     *
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function cancelNotification($notification)
    {
        $validator = Validator::make(['id' => $notification], [
            'id' => 'required|exists:telegram_scholarship_notifications,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notification = TelegramScholarshipNotification::findOrFail($notification);

        if ($notification->sent_at) {
            return response()->json(['errors' => ['Cannot cancel a notification that has already been sent']], 422);
        }

        $notification->scheduled_at = null;
        $notification->status = 'cancelled';
        $notification->save();

        return response()->json([
            'message' => 'Notification cancelled successfully',
            'notification' => new TelegramScholarshipNotificationResource($notification)
        ]);
    }

    /**
     * Resend failed notification.
     *
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function resendNotification($notification)
    {
        $validator = Validator::make(['id' => $notification], [
            'id' => 'required|exists:telegram_scholarship_notifications,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notification = TelegramScholarshipNotification::findOrFail($notification);

        if ($notification->status !== 'failed') {
            return response()->json(['errors' => ['Can only resend failed notifications']], 422);
        }

        // In a real implementation, this would integrate with Telegram API
        // For now, we'll just mark it as sent
        $notification->sent_at = now();
        $notification->status = 'sent';
        $notification->save();

        return response()->json([
            'message' => 'Notification resent successfully',
            'notification' => new TelegramScholarshipNotificationResource($notification)
        ]);
    }

    /**
     * Duplicate notification.
     *
     * @param  int  $notification
     * @return \Illuminate\Http\Response
     */
    public function duplicateNotification($notification)
    {
        $validator = Validator::make(['id' => $notification], [
            'id' => 'required|exists:telegram_scholarship_notifications,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $originalNotification = TelegramScholarshipNotification::findOrFail($notification);

        $newNotification = $originalNotification->replicate();
        $newNotification->scheduled_at = null;
        $newNotification->sent_at = null;
        $newNotification->status = 'pending';
        $newNotification->save();

        return response()->json([
            'message' => 'Notification duplicated successfully',
            'notification' => new TelegramScholarshipNotificationResource($newNotification)
        ]);
    }

    /**
     * Get notifications by sender.
     *
     * @param  int  $senderId
     * @return \Illuminate\Http\Response
     */
    public function getBySender($senderId)
    {
        $validator = Validator::make(['sent_by' => $senderId], [
            'sent_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $notifications = TelegramScholarshipNotification::where('sent_by', $senderId)
            ->with(['scholarship', 'scholarshipType', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return TelegramScholarshipNotificationResource::collection($notifications);
    }
}
