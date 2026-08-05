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
            'campus_name' => $this->campus_name,
            'city' => $this->city,
            'departments_summary' => $this->departments_summary,
        ];
    }
}
