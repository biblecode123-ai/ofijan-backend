<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ScholarshipResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'requirements' => $this->requirements,
            'benefits' => $this->benefits,
            'application_deadline' => $this->application_deadline,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'scholarship_type_id' => $this->scholarship_type_id,
            'created_by' => $this->created_by,
            'status' => $this->status,
            'max_applicants' => $this->max_applicants,
            'application_link' => $this->application_link,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'type' => $this->whenLoaded('type', function () {
                return [
                    'id' => $this->type->id,
                    'type_name' => $this->type->type_name,
                    'description' => $this->type->description,
                ];
            }),
            
            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                    'role' => $this->creator->role,
                ];
            }),
            
            // Multiple images support
            'images' => $this->whenLoaded('images', function () {
                return $this->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'url' => asset('storage/' . $image->image_url),
                        'image_url' => $image->image_url,
                        'caption' => $image->caption,
                        'sort_order' => $image->sort_order,
                    ];
                });
            }),
            
            'has_multiple_images' => $this->whenLoaded('images', function () {
                return $this->images->isNotEmpty();
            }),
            
            'image_count' => $this->whenLoaded('images', function () {
                return $this->images->count();
            }),
            
            // Computed properties
            'is_active' => $this->status === 'active',
            'is_expired' => $this->application_deadline <= now(),
            'is_upcoming_deadline' => $this->application_deadline > now() && $this->application_deadline <= now()->addDays(30),
            'days_until_deadline' => $this->getDaysUntilDeadline(),
            'deadline_status' => $this->getDeadlineStatus(),
            'amount_formatted' => $this->formatAmount(),
            'status_label' => $this->getStatusLabel(),
            'has_application_link' => !empty($this->application_link),
            'has_contact_info' => !empty($this->contact_email) || !empty($this->contact_phone),
            'urgency_level' => $this->getUrgencyLevel(),
            
            // Additional metadata for different contexts
            'summary' => $this->when($request->routeIs('scholarships.index'), function () {
                return [
                    'id' => $this->id,
                    'title' => $this->title,
                    'amount' => $this->amount,
                    'currency' => $this->currency,
                    'deadline' => $this->application_deadline,
                    'status' => $this->status,
                    'type' => $this->whenLoaded('type', function () {
                        return $this->type->type_name;
                    }),
                    'days_until_deadline' => $this->getDaysUntilDeadline(),
                ];
            }),
            
            'detailed' => $this->when($request->routeIs('scholarships.show'), function () {
                return [
                    'full_description' => $this->description,
                    'requirements_details' => $this->requirements,
                    'benefits_details' => $this->benefits,
                    'contact_info' => [
                        'email' => $this->contact_email,
                        'phone' => $this->contact_phone,
                        'has_link' => !empty($this->application_link),
                        'application_link' => $this->application_link,
                    ],
                    'deadline_info' => [
                        'deadline' => $this->application_deadline,
                        'days_until' => $this->getDaysUntilDeadline(),
                        'status' => $this->getDeadlineStatus(),
                        'urgency' => $this->getUrgencyLevel(),
                    ],
                    'financial_info' => [
                        'amount' => $this->amount,
                        'currency' => $this->currency,
                        'formatted' => $this->formatAmount(),
                    ],
                    'type_details' => $this->whenLoaded('type'),
                    'creator_details' => $this->whenLoaded('creator'),
                ];
            }),
            
            'featured' => $this->when($request->routeIs('scholarships.featured'), function () {
                return [
                    'id' => $this->id,
                    'title' => $this->title,
                    'amount' => $this->amount,
                    'currency' => $this->currency,
                    'deadline' => $this->application_deadline,
                    'days_until_deadline' => $this->getDaysUntilDeadline(),
                    'urgency_level' => $this->getUrgencyLevel(),
                    'type' => $this->whenLoaded('type', function () {
                        return $this->type->type_name;
                    }),
                    'description_preview' => substr($this->description, 0, 150) . (strlen($this->description) > 150 ? '...' : ''),
                ];
            }),
            
            'management' => $this->when($request->routeIs('scholarships.statistics') || $request->routeIs('scholarships.dashboard'), function () {
                return [
                    'id' => $this->id,
                    'title' => $this->title,
                    'status' => $this->status,
                    'status_label' => $this->getStatusLabel(),
                    'amount' => $this->amount,
                    'currency' => $this->currency,
                    'deadline' => $this->application_deadline,
                    'days_until_deadline' => $this->getDaysUntilDeadline(),
                    'deadline_status' => $this->getDeadlineStatus(),
                    'urgency_level' => $this->getUrgencyLevel(),
                    'type' => $this->whenLoaded('type', function () {
                        return $this->type->type_name;
                    }),
                    'creator' => $this->whenLoaded('creator', function () {
                        return $this->creator->name;
                    }),
                    'analytics' => [
                        'is_active' => $this->status === 'active',
                        'is_expired' => $this->application_deadline <= now(),
                        'has_contact_info' => !empty($this->contact_email) || !empty($this->contact_phone),
                        'has_application_link' => !empty($this->application_link),
                        'max_applicants' => $this->max_applicants,
                    ],
                ];
            }),
        ];
    }
    
    /**
     * Get days until deadline.
     *
     * @return int|null
     */
    private function getDaysUntilDeadline()
    {
        if ($this->application_deadline <= now()) {
            return 0;
        }
        
        return now()->diffInDays($this->application_deadline);
    }
    
    /**
     * Get deadline status.
     *
     * @return string
     */
    private function getDeadlineStatus()
    {
        if ($this->application_deadline <= now()) {
            return 'expired';
        } elseif ($this->application_deadline <= now()->addDays(7)) {
            return 'urgent';
        } elseif ($this->application_deadline <= now()->addDays(30)) {
            return 'upcoming';
        } else {
            return 'open';
        }
    }
    
    /**
     * Format amount with currency.
     *
     * @return string
     */
    private function formatAmount()
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'CNY' => '¥',
            'INR' => '₹',
        ];
        
        $symbol = $symbols[$this->currency] ?? $this->currency;
        
        return $symbol . number_format($this->amount, 2);
    }
    
    /**
     * Get human-readable status label.
     *
     * @return string
     */
    private function getStatusLabel()
    {
        $labels = [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'expired' => 'Expired',
        ];
        
        return $labels[$this->status] ?? 'Unknown';
    }
    
    /**
     * Get urgency level based on deadline.
     *
     * @return string
     */
    private function getUrgencyLevel()
    {
        if ($this->application_deadline <= now()) {
            return 'expired';
        } elseif ($this->application_deadline <= now()->addDays(3)) {
            return 'critical';
        } elseif ($this->application_deadline <= now()->addDays(7)) {
            return 'high';
        } elseif ($this->application_deadline <= now()->addDays(30)) {
            return 'medium';
        } else {
            return 'low';
        }
    }
}
