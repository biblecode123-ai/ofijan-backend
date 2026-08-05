<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversityTravelRouteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'primary_transport' => $this->primary_transport,
            'aa_departure_terminal' => $this->aa_departure_terminal,
            'major_transit_cities' => $this->major_transit_cities,
            'estimated_duration' => $this->estimated_duration,
        ];
    }
}
