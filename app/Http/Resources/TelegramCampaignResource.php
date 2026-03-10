<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TelegramCampaignResource extends JsonResource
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
            'campaign_name' => $this->campaign_name,
            'campaign_type' => $this->campaign_type,
            'target_audience' => $this->target_audience,
            'message_content' => $this->message_content,
            'media_url' => $this->media_url,
            'button_text' => $this->button_text,
            'button_url' => $this->button_url,
            'scheduled_at' => $this->scheduled_at,
            'sent_at' => $this->sent_at,
            'is_active' => $this->is_active,
            'send_immediately' => $this->send_immediately,
            'target_roles' => $this->target_roles,
            'target_specific_users' => $this->target_specific_users,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                    'role' => $this->creator->role,
                ];
            }),
            
            // Computed properties
            'has_media' => !empty($this->media_url),
            'has_button' => !empty($this->button_text) && !empty($this->button_url),
            'is_scheduled' => !empty($this->scheduled_at),
            'is_sent' => !empty($this->sent_at),
            'is_draft' => !$this->is_active && !$this->sent_at,
            'is_ready_to_send' => $this->is_active && !$this->sent_at && !$this->scheduled_at,
            'campaign_type_label' => $this->getCampaignTypeLabel(),
            'target_audience_label' => $this->getTargetAudienceLabel(),
            'status_label' => $this->getStatusLabel(),
            'scheduled_at_formatted' => $this->when($this->scheduled_at, $this->formatDateTime($this->scheduled_at)),
            'sent_at_formatted' => $this->when($this->sent_at, $this->formatDateTime($this->sent_at)),
            'message_preview' => $this->getMessagePreview(),
            'time_until_send' => $this->when($this->scheduled_at, $this->getTimeUntilSend()),
            'campaign_performance' => $this->getCampaignPerformance(),
            
            // Additional metadata for different contexts
            'summary' => $this->when($request->routeIs('telegram-campaigns.index'), function () {
                return [
                    'id' => $this->id,
                    'campaign_name' => $this->campaign_name,
                    'campaign_type' => $this->campaign_type,
                    'campaign_type_label' => $this->getCampaignTypeLabel(),
                    'target_audience' => $this->target_audience,
                    'target_audience_label' => $this->getTargetAudienceLabel(),
                    'status_label' => $this->getStatusLabel(),
                    'message_preview' => $this->getMessagePreview(),
                    'creator_name' => $this->whenLoaded('creator', function () {
                        return $this->creator->name;
                    }),
                    'scheduled_at' => $this->scheduled_at,
                    'sent_at' => $this->sent_at,
                    'is_active' => $this->is_active,
                ];
            }),
            
            'detailed' => $this->when($request->routeIs('telegram-campaigns.show'), function () {
                return [
                    'campaign_details' => [
                        'name' => $this->campaign_name,
                        'type' => [
                            'campaign_type' => $this->campaign_type,
                            'campaign_type_label' => $this->getCampaignTypeLabel(),
                        ],
                        'audience' => [
                            'target_audience' => $this->target_audience,
                            'target_audience_label' => $this->getTargetAudienceLabel(),
                            'target_roles' => $this->target_roles,
                            'target_specific_users' => $this->target_specific_users,
                        ],
                    ],
                    'content_details' => [
                        'message_content' => $this->message_content,
                        'message_preview' => $this->getMessagePreview(),
                        'media_url' => $this->media_url,
                        'has_media' => !empty($this->media_url),
                        'button_text' => $this->button_text,
                        'button_url' => $this->button_url,
                        'has_button' => !empty($this->button_text) && !empty($this->button_url),
                    ],
                    'timing_details' => [
                        'is_active' => $this->is_active,
                        'send_immediately' => $this->send_immediately,
                        'scheduled_at' => $this->scheduled_at,
                        'scheduled_at_formatted' => $this->when($this->scheduled_at, $this->formatDateTime($this->scheduled_at)),
                        'sent_at' => $this->sent_at,
                        'sent_at_formatted' => $this->when($this->sent_at, $this->formatDateTime($this->sent_at)),
                        'time_until_send' => $this->when($this->scheduled_at, $this->getTimeUntilSend()),
                    ],
                    'status_info' => [
                        'status_label' => $this->getStatusLabel(),
                        'is_draft' => !$this->is_active && !$this->sent_at,
                        'is_scheduled' => !empty($this->scheduled_at),
                        'is_sent' => !empty($this->sent_at),
                        'is_ready_to_send' => $this->is_active && !$this->sent_at && !$this->scheduled_at,
                    ],
                    'context_info' => [
                        'creator_details' => $this->whenLoaded('creator'),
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
            
            'analytics' => $this->when($request->routeIs('telegram-campaigns.statistics') || $request->routeIs('telegram-campaigns.dashboard'), function () {
                return [
                    'id' => $this->id,
                    'campaign_name' => $this->campaign_name,
                    'campaign_type' => $this->campaign_type,
                    'campaign_type_label' => $this->getCampaignTypeLabel(),
                    'target_audience' => $this->target_audience,
                    'target_audience_label' => $this->getTargetAudienceLabel(),
                    'creator_name' => $this->whenLoaded('creator', function () {
                        return $this->creator->name;
                    }),
                    'analytics_data' => [
                        'status_label' => $this->getStatusLabel(),
                        'is_active' => $this->is_active,
                        'is_sent' => !empty($this->sent_at),
                        'is_scheduled' => !empty($this->scheduled_at),
                        'has_media' => !empty($this->media_url),
                        'has_button' => !empty($this->button_text),
                        'message_length' => strlen($this->message_content),
                        'target_specific' => $this->target_audience === 'specific_roles' || $this->target_audience === 'specific_users',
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
     * Get campaign type label.
     *
     * @return string
     */
    private function getCampaignTypeLabel()
    {
        $labels = [
            'announcement' => 'Announcement',
            'promotional' => 'Promotional',
            'reminder' => 'Reminder',
            'notification' => 'Notification',
            'survey' => 'Survey',
        ];
        
        return $labels[$this->campaign_type] ?? 'Unknown';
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
            'students' => 'Students',
            'teachers' => 'Teachers',
            'admins' => 'Administrators',
            'specific_roles' => 'Specific Roles',
            'specific_users' => 'Specific Users',
        ];
        
        return $labels[$this->target_audience] ?? 'Unknown';
    }
    
    /**
     * Get status label.
     *
     * @return string
     */
    private function getStatusLabel()
    {
        if ($this->sent_at) {
            return 'Sent';
        } elseif ($this->scheduled_at && $this->scheduled_at > now()) {
            return 'Scheduled';
        } elseif ($this->is_active) {
            return 'Active';
        } else {
            return 'Draft';
        }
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
        if (!$this->message_content) {
            return 'No message content';
        }
        
        $preview = substr($this->message_content, 0, 100);
        if (strlen($this->message_content) > 100) {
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
     * Get campaign performance metrics.
     *
     * @return array
     */
    private function getCampaignPerformance()
    {
        // In a real implementation, this would fetch actual performance data
        // For now, we'll return placeholder data
        return [
            'sent_count' => $this->sent_at ? rand(100, 1000) : 0,
            'delivered_count' => $this->sent_at ? rand(90, 950) : 0,
            'read_count' => $this->sent_at ? rand(50, 800) : 0,
            'click_count' => $this->button_url && $this->sent_at ? rand(10, 200) : 0,
            'engagement_rate' => $this->sent_at ? round(rand(5, 25), 2) . '%' : '0%',
            'delivery_rate' => $this->sent_at ? round(rand(85, 98), 2) . '%' : '0%',
        ];
    }
}
