<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TelegramScholarshipNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'scholarship_id' => $this->scholarship_id,
            'scholarship_type_id' => $this->scholarship_type_id,
            'notification_type' => $this->notification_type,
            'message_template' => $this->message_template,
            'custom_message' => $this->custom_message,
            'target_audience' => $this->target_audience,
            'target_users' => $this->target_users,
            'target_user_ids' => $this->target_user_ids,
            'send_immediately' => $this->send_immediately,
            'scheduled_at' => $this->scheduled_at,
            'sent_at' => $this->sent_at,
            'status' => $this->status,
            'priority' => $this->priority,
            'sent_by' => $this->sent_by,
            'include_scholarship_details' => $this->include_scholarship_details,
            'include_deadline_info' => $this->include_deadline_info,
            'include_application_link' => $this->include_application_link,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'scholarship' => $this->whenLoaded('scholarship', function () {
                return [
                    'id' => $this->scholarship->id,
                    'title' => $this->scholarship->title,
                    'description' => $this->scholarship->description,
                    'amount' => $this->scholarship->amount,
                    'currency' => $this->scholarship->currency,
                    'application_deadline' => $this->scholarship->application_deadline,
                    'status' => $this->scholarship->status,
                ];
            }),
            
            'scholarship_type' => $this->whenLoaded('scholarshipType', function () {
                return [
                    'id' => $this->scholarshipType->id,
                    'type_name' => $this->scholarshipType->type_name,
                    'description' => $this->scholarshipType->description,
                    'icon' => $this->scholarshipType->icon,
                    'color' => $this->scholarshipType->color,
                ];
            }),
            
            'sent_by_user' => $this->whenLoaded('sentBy', function () {
                return [
                    'id' => $this->sentBy->id,
                    'name' => $this->sentBy->name,
                    'email' => $this->sentBy->email,
                    'role' => $this->sentBy->role,
                ];
            }),
            
            // Computed properties
            'has_scholarship' => !empty($this->scholarship_id),
            'has_scholarship_type' => !empty($this->scholarship_type_id),
            'has_custom_message' => !empty($this->custom_message),
            'has_target_users' => !empty($this->target_user_ids),
            'is_scheduled' => !empty($this->scheduled_at),
            'is_sent' => !empty($this->sent_at),
            'is_pending' => !$this->sent_at && !$this->scheduled_at,
            'is_failed' => $this->status === 'failed',
            'is_cancelled' => $this->status === 'cancelled',
            'notification_type_label' => $this->getNotificationTypeLabel(),
            'target_audience_label' => $this->getTargetAudienceLabel(),
            'priority_label' => $this->getPriorityLabel(),
            'status_label' => $this->getStatusLabel(),
            'scheduled_at_formatted' => $this->when($this->scheduled_at, $this->formatDateTime($this->scheduled_at)),
            'sent_at_formatted' => $this->when($this->sent_at, $this->formatDateTime($this->sent_at)),
            'message_preview' => $this->getMessagePreview(),
            'time_until_send' => $this->when($this->scheduled_at, $this->getTimeUntilSend()),
            'delivery_status' => $this->getDeliveryStatus(),
            'notification_performance' => $this->getNotificationPerformance(),
            
            // Additional metadata for different contexts
            'summary' => $this->when($request->routeIs('telegram-scholarship-notifications.index'), function () {
                return [
                    'id' => $this->id,
                    'notification_type' => $this->notification_type,
                    'notification_type_label' => $this->getNotificationTypeLabel(),
                    'target_audience' => $this->target_audience,
                    'target_audience_label' => $this->getTargetAudienceLabel(),
                    'status_label' => $this->getStatusLabel(),
                    'priority_label' => $this->getPriorityLabel(),
                    'message_preview' => $this->getMessagePreview(),
                    'scholarship_title' => $this->whenLoaded('scholarship', function () {
                        return $this->scholarship->title;
                    }),
                    'sender_name' => $this->whenLoaded('sentBy', function () {
                        return $this->sentBy->name;
                    }),
                    'scheduled_at' => $this->scheduled_at,
                    'sent_at' => $this->sent_at,
                ];
            }),
            
            'detailed' => $this->when($request->routeIs('telegram-scholarship-notifications.show'), function () {
                return [
                    'notification_details' => [
                        'type' => [
                            'notification_type' => $this->notification_type,
                            'notification_type_label' => $this->getNotificationTypeLabel(),
                        ],
                        'priority' => [
                            'priority' => $this->priority,
                            'priority_label' => $this->getPriorityLabel(),
                        ],
                        'audience' => [
                            'target_audience' => $this->target_audience,
                            'target_audience_label' => $this->getTargetAudienceLabel(),
                            'target_user_ids' => $this->target_user_ids,
                            'has_target_users' => !empty($this->target_user_ids),
                        ],
                    ],
                    'content_details' => [
                        'message_template' => $this->message_template,
                        'custom_message' => $this->custom_message,
                        'has_custom_message' => !empty($this->custom_message),
                        'message_preview' => $this->getMessagePreview(),
                        'include_scholarship_details' => $this->include_scholarship_details,
                        'include_deadline_info' => $this->include_deadline_info,
                        'include_application_link' => $this->include_application_link,
                    ],
                    'timing_details' => [
                        'send_immediately' => $this->send_immediately,
                        'scheduled_at' => $this->scheduled_at,
                        'scheduled_at_formatted' => $this->when($this->scheduled_at, $this->formatDateTime($this->scheduled_at)),
                        'sent_at' => $this->sent_at,
                        'sent_at_formatted' => $this->when($this->sent_at, $this->formatDateTime($this->sent_at)),
                        'time_until_send' => $this->when($this->scheduled_at, $this->getTimeUntilSend()),
                    ],
                    'status_info' => [
                        'status' => $this->status,
                        'status_label' => $this->getStatusLabel(),
                        'is_pending' => !$this->sent_at && !$this->scheduled_at,
                        'is_scheduled' => !empty($this->scheduled_at),
                        'is_sent' => !empty($this->sent_at),
                        'is_failed' => $this->status === 'failed',
                        'is_cancelled' => $this->status === 'cancelled',
                    ],
                    'context_info' => [
                        'scholarship_details' => $this->whenLoaded('scholarship'),
                        'scholarship_type_details' => $this->whenLoaded('scholarshipType'),
                        'sender_details' => $this->whenLoaded('sentBy'),
                        'created_at' => $this->created_at,
                        'updated_at' => $this->updated_at,
                    ],
                    'metadata_info' => [
                        'metadata' => $this->metadata,
                        'has_metadata' => !empty($this->metadata),
                        'metadata_count' => is_array($this->metadata) ? count($this->metadata) : 0,
                    ],
                ];
            }),
            
            'analytics' => $this->when($request->routeIs('telegram-scholarship-notifications.statistics') || $request->routeIs('telegram-scholarship-notifications.dashboard'), function () {
                return [
                    'id' => $this->id,
                    'notification_type' => $this->notification_type,
                    'notification_type_label' => $this->getNotificationTypeLabel(),
                    'target_audience' => $this->target_audience,
                    'target_audience_label' => $this->getTargetAudienceLabel(),
                    'priority' => $this->priority,
                    'priority_label' => $this->getPriorityLabel(),
                    'status' => $this->status,
                    'status_label' => $this->getStatusLabel(),
                    'scholarship_title' => $this->whenLoaded('scholarship', function () {
                        return $this->scholarship->title;
                    }),
                    'scholarship_type_name' => $this->whenLoaded('scholarshipType', function () {
                        return $this->scholarshipType->type_name;
                    }),
                    'sender_name' => $this->whenLoaded('sentBy', function () {
                        return $this->sentBy->name;
                    }),
                    'analytics_data' => [
                        'is_sent' => !empty($this->sent_at),
                        'is_scheduled' => !empty($this->scheduled_at),
                        'is_failed' => $this->status === 'failed',
                        'has_custom_message' => !empty($this->custom_message),
                        'includes_scholarship_details' => $this->include_scholarship_details,
                        'includes_deadline_info' => $this->include_deadline_info,
                        'includes_application_link' => $this->include_application_link,
                        'message_length' => strlen($this->message_template),
                        'target_specific_users' => $this->target_audience === 'specific_users',
                    ],
                    'timing_data' => [
                        'created_at' => $this->created_at,
                        'scheduled_at' => $this->scheduled_at,
                        'sent_at' => $this->sent_at,
                        'time_until_send' => $this->when($this->scheduled_at, $this->getTimeUntilSend()),
                        'days_since_creation' => $this->created_at->diffInDays(now()),
                    ],
                ];
            }),
        ];
    }
    
    /**
     * Get notification type label.
     *
     * @return string
     */
    private function getNotificationTypeLabel()
    {
        $labels = [
            'new_scholarship' => 'New Scholarship',
            'deadline_reminder' => 'Deadline Reminder',
            'deadline_alert' => 'Deadline Alert',
            'application_reminder' => 'Application Reminder',
            'status_update' => 'Status Update',
            'promotional' => 'Promotional',
        ];
        
        return $labels[$this->notification_type] ?? 'Unknown';
    }
    
    /**
     * Get target audience label.
     *
     * @return string
     */
    private function getTargetAudienceLabel()
    {
        $labels = [
            'all' => 'All Users',
            'subscribed' => 'Subscribed Users',
            'specific_users' => 'Specific Users',
            'by_preference' => 'By Preference',
            'by_type' => 'By Scholarship Type',
        ];
        
        return $labels[$this->target_audience] ?? 'Unknown';
    }
    
    /**
     * Get priority label.
     *
     * @return string
     */
    private function getPriorityLabel()
    {
        $labels = [
            'low' => 'Low',
            'normal' => 'Normal',
            'high' => 'High',
            'urgent' => 'Urgent',
        ];
        
        return $labels[$this->priority] ?? 'Normal';
    }
    
    /**
     * Get status label.
     *
     * @return string
     */
    private function getStatusLabel()
    {
        $labels = [
            'pending' => 'Pending',
            'scheduled' => 'Scheduled',
            'sent' => 'Sent',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
        ];
        
        return $labels[$this->status] ?? 'Unknown';
    }
    
    /**
     * Format date time.
     *
     * @param  string  $dateTime
     * @return string
     */
    private function formatDateTime($dateTime)
    {
        return $dateTime ? $dateTime->format('M j, Y h:i A') : null;
    }
    
    /**
     * Get message preview.
     *
     * @return string
     */
    private function getMessagePreview()
    {
        $message = $this->custom_message ?: $this->message_template;
        
        if (!$message) {
            return 'No message content';
        }
        
        $preview = substr($message, 0, 100);
        if (strlen($message) > 100) {
            $preview .= '...';
        }
        
        return $preview;
    }
    
    /**
     * Get time until send.
     *
     * @return string
     */
    private function getTimeUntilSend()
    {
        if (!$this->scheduled_at) {
            return null;
        }
        
        $now = now();
        $scheduled = $this->scheduled_at;
        
        if ($scheduled <= $now) {
            return 'Overdue';
        }
        
        $diff = $now->diff($scheduled);
        
        if ($diff->days > 0) {
            return $diff->days . ' day' . ($diff->days > 1 ? 's' : '') . ' ' . $diff->h . 'h ' . $diff->i . 'm';
        } elseif ($diff->h > 0) {
            return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ' . $diff->i . 'm';
        } else {
            return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
        }
    }
    
    /**
     * Get delivery status.
     *
     * @return array
     */
    private function getDeliveryStatus()
    {
        if ($this->sent_at) {
            return [
                'status' => 'delivered',
                'label' => 'Delivered',
                'delivered_at' => $this->sent_at,
                'delivered_at_formatted' => $this->formatDateTime($this->sent_at),
            ];
        } elseif ($this->scheduled_at && $this->scheduled_at > now()) {
            return [
                'status' => 'scheduled',
                'label' => 'Scheduled',
                'scheduled_at' => $this->scheduled_at,
                'scheduled_at_formatted' => $this->formatDateTime($this->scheduled_at),
                'time_until_send' => $this->getTimeUntilSend(),
            ];
        } elseif ($this->status === 'failed') {
            return [
                'status' => 'failed',
                'label' => 'Failed',
                'error_message' => 'Delivery failed',
            ];
        } elseif ($this->status === 'cancelled') {
            return [
                'status' => 'cancelled',
                'label' => 'Cancelled',
            ];
        } else {
            return [
                'status' => 'pending',
                'label' => 'Pending',
            ];
        }
    }
    
    /**
     * Get notification performance metrics.
     *
     * @return array
     */
    private function getNotificationPerformance()
    {
        // In a real implementation, this would fetch actual performance data
        // For now, we'll return placeholder data
        $isSent = !empty($this->sent_at);
        
        return [
            'sent_count' => $isSent ? rand(50, 500) : 0,
            'delivered_count' => $isSent ? rand(45, 480) : 0,
            'read_count' => $isSent ? rand(25, 350) : 0,
            'click_count' => $this->include_application_link && $isSent ? rand(5, 50) : 0,
            'engagement_rate' => $isSent ? round(rand(3, 15), 2) . '%' : '0%',
            'delivery_rate' => $isSent ? round(rand(85, 98), 2) . '%' : '0%',
            'read_rate' => $isSent ? round(rand(40, 75), 2) . '%' : '0%',
            'click_rate' => $this->include_application_link && $isSent ? round(rand(2, 12), 2) . '%' : '0%',
        ];
    }
}
