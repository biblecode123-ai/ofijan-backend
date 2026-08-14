<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversitySocialMediaHandleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $key = strtolower($this->platform_name ?? '');

        return [
            'id' => $this->id,
            'university_id' => $this->university_id,
            'platform_name' => $this->platform_name,
            'platform_key' => $key,
            'handle_url' => $this->handle_url,
            'url' => $this->handle_url,
        ];
    }
}
