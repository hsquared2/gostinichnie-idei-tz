<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuidesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->offsetGet('id'),
            'name' => $this->offsetGet('name'),
            'yearsOfExperience' => $this->offsetGet('experience_years'),
        ];
    }
}
