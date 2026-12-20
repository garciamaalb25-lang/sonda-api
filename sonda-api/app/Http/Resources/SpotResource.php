<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SpotResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'bottom_type' => $this->bottom_type,
            'min_depth' => $this->min_depth,
            'max_depth' => $this->max_depth,
            'legal_status' => $this->legal_status,
            'validated' => $this->validated,
            'access_type' => $this->access_type,
            'description' => $this->description,
            'species' => $this->species,
            'zone_id' => $this->zone_id,
            'user_id' => $this->user_id,
            'zone' => new ZoneResource($this->whenLoaded('zone')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
