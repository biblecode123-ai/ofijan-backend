<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $campuses = $this->whenLoaded('campuses');
        $travelRoute = $this->whenLoaded('travelRoute');
        $socialMedia = $this->whenLoaded('socialMediaHandles');

        return [
            'id' => $this->id,
            'name' => $this->name_en ?? $this->name_am ?? '',
            'name_en' => $this->name_en,
            'name_am' => $this->name_am,
            'slug' => $this->slug,
            'short_name' => $this->short_name,
            'description' => $this->description,
            'history' => $this->history,
            'mission' => $this->mission,
            'vision' => $this->vision,
            'logo' => $this->logo,
            'cover_image' => $this->cover_image,
            'city' => $this->city,
            'region' => $this->region,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'email' => $this->email,
            'phone' => $this->phone,
            'institution_type' => $this->institution_type,
            'generation' => $this->generation,
            'distance_from_addis' => $this->distance_from_aa_km,
            'distance_from_aa_km' => $this->distance_from_aa_km,
            'weather_description' => $this->weather_description,
            'cafe_quality_info' => $this->cafe_quality_info,
            'restroom_condition' => $this->restroom_condition,
            'utilities_status' => $this->utilities_status,
            'cost_of_living_index' => $this->cost_of_living_index,
            'website' => $this->official_website,
            'official_website' => $this->official_website,
            'general_notes' => $this->general_notes,
            'campuses' => $campuses ? UniversityCampusResource::collection($campuses) : [],
            'campuses_count' => $this->whenCounted('campuses'),
            'travel_route' => $travelRoute ? new UniversityTravelRouteResource($travelRoute) : null,
            'social_media_handles' => $socialMedia ? UniversitySocialMediaHandleResource::collection($socialMedia) : [],
            'social_media' => $socialMedia ? UniversitySocialMediaHandleResource::collection($socialMedia) : null,
            'reviews_count' => $this->whenCounted('reviews'),
            'reviews_avg_rating' => $this->whenAggregated('reviews', 'rating', 'avg'),
            'average_rating' => $this->whenAggregated('reviews', 'rating', 'avg'),
            'total_reviews' => $this->whenCounted('reviews'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
