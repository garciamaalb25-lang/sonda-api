<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ForecastResource extends JsonResource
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
            'date' => $this->date,
            'visibility' => $this->visibility,
            'visibility_level' => $this->visibility_level,
            'water_temperature' => $this->water_temperature,
            'air_temperature' => $this->air_temperature,
            'wind_speed' => $this->wind_speed,
            'wind_direction' => $this->wind_direction,
            'wave_height' => $this->wave_height,
            'suitable' => $this->suitable,
            'zone_id' => $this->zone_id,
            'zone' => new ZoneResource($this->whenLoaded('zone')),
            'tides' => TideResource::collection($this->whenLoaded('tides')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
