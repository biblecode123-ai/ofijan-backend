<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ScholarshipTypeResource extends JsonResource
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
            'type_name' => $this->type_name,
            'description' => $this->description,
            'icon' => $this->icon,
            'color' => $this->color,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'scholarships' => $this->whenLoaded('scholarships', function () {
                return $this->scholarships->map(function ($scholarship) {
                    return [
                        'id' => $scholarship->id,
                        'title' => $scholarship->title,
                        'amount' => $scholarship->amount,
                        'currency' => $scholarship->currency,
                        'application_deadline' => $scholarship->application_deadline,
                        'status' => $scholarship->status,
                    ];
                });
            }),
            
            'scholarships_count' => $this->when(isset($this->scholarships_count), $this->scholarships_count),
            
            // Computed properties
            'is_popular' => $this->isPopular(),
            'has_scholarships' => $this->hasScholarships(),
            'status_label' => $this->getStatusLabel(),
            'has_icon' => !empty($this->icon),
            'has_color' => !empty($this->color),
            'popularity_rank' => $this->getPopularityRank(),
            
            // Additional metadata for different contexts
            'summary' => $this->when($request->routeIs('scholarship-types.index'), function () {
                return [
                    'id' => $this->id,
                    'type_name' => $this->type_name,
                    'scholarships_count' => $this->scholarships_count ?? 0,
                    'is_active' => $this->is_active,
                    'has_icon' => !empty($this->icon),
                    'has_color' => !empty($this->color),
                ];
            }),
            
            'detailed' => $this->when($request->routeIs('scholarship-types.show'), function () {
                return [
                    'full_description' => $this->description,
                    'visual_info' => [
                        'icon' => $this->icon,
                        'color' => $this->color,
                        'has_icon' => !empty($this->icon),
                        'has_color' => !empty($this->color),
                    ],
                    'scholarship_info' => [
                        'has_scholarships' => $this->hasScholarships(),
                        'scholarships_count' => $this->scholarships_count ?? 0,
                        'is_popular' => $this->isPopular(),
                        'recent_scholarships' => $this->whenLoaded('scholarships'),
                    ],
                    'status_info' => [
                        'is_active' => $this->is_active,
                        'status_label' => $this->getStatusLabel(),
                    ],
                ];
            }),
            
            'management' => $this->when($request->routeIs('scholarship-types.statistics') || $request->routeIs('scholarship-types.dashboard'), function () {
                return [
                    'id' => $this->id,
                    'type_name' => $this->type_name,
                    'is_active' => $this->is_active,
                    'status_label' => $this->getStatusLabel(),
                    'scholarships_count' => $this->scholarships_count ?? 0,
                    'has_scholarships' => $this->hasScholarships(),
                    'is_popular' => $this->isPopular(),
                    'popularity_rank' => $this->getPopularityRank(),
                    'visual_info' => [
                        'has_icon' => !empty($this->icon),
                        'has_color' => !empty($this->color),
                    ],
                    'analytics' => [
                        'created_at' => $this->created_at,
                        'updated_at' => $this->updated_at,
                        'days_since_creation' => $this->created_at->diffInDays(now()),
                    ],
                ];
            }),
        ];
    }
    
    /**
     * Check if the scholarship type is popular (has more than average scholarships).
     *
     * @return bool
     */
    private function isPopular()
    {
        if (!isset($this->scholarships_count)) {
            return false;
        }
        
        $averageScholarships = \App\Models\ScholarshipType::withCount('scholarships')
            ->avg('scholarships_count');
        
        return $this->scholarships_count > $averageScholarships;
    }
    
    /**
     * Check if the scholarship type has associated scholarships.
     *
     * @return bool
     */
    private function hasScholarships()
    {
        if (isset($this->scholarships_count)) {
            return $this->scholarships_count > 0;
        }
        
        return $this->whenLoaded('scholarships', function () {
            return $this->scholarships->isNotEmpty();
        }, false);
    }
    
    /**
     * Get human-readable status label.
     *
     * @return string
     */
    private function getStatusLabel()
    {
        return $this->is_active ? 'Active' : 'Inactive';
    }
    
    /**
     * Get popularity rank among all scholarship types.
     *
     * @return int|null
     */
    private function getPopularityRank()
    {
        if (!isset($this->scholarships_count)) {
            return null;
        }
        
        $allTypes = \App\Models\ScholarshipType::withCount('scholarships')
            ->orderBy('scholarships_count', 'desc')
            ->pluck('id')
            ->search($this->id);
        
        return $allTypes !== false ? $allTypes + 1 : null;
    }
}
