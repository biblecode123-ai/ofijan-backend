<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name_en' => $this->name_en,
            'name_am' => $this->name_am,
            'institution_type' => $this->institution_type,
            'generation' => $this->generation,
            'distance_from_aa_km' => $this->distance_from_aa_km,
            'weather_description' => $this->weather_description,
            'cafe_quality_info' => $this->cafe_quality_info,
            'restroom_condition' => $this->restroom_condition,
            'utilities_status' => $this->utilities_status,
            'cost_of_living_index' => $this->cost_of_living_index,
            'official_website' => $this->official_website,
            'general_notes' => $this->general_notes,
            'campuses' => UniversityCampusResource::collection($this->whenLoaded('campuses')),
            'travel_route' => new UniversityTravelRouteResource($this->whenLoaded('travelRoute')),
            'social_media_handles' => UniversitySocialMediaHandleResource::collection($this->whenLoaded('socialMediaHandles')),
            'reviews_count' => $this->whenCounted('reviews'),
            'reviews_avg_rating' => $this->whenAggregated('reviews', 'rating', 'avg'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('universities', 'slug')) {
            $data['slug'] = $this->slug;
        }

        return $data;
    }
}
