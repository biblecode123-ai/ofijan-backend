<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversityCampusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'university_id' => $this->university_id,
            'name' => $this->campus_name,
            'campus_name' => $this->campus_name,
            'city' => $this->city,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'description' => $this->description ?: $this->departments_summary,
            'departments_summary' => $this->departments_summary,
            'facilities' => $this->facilities,
            'map_url' => $this->map_url,
            'sort_order' => $this->sort_order,
        ];
    }
}
