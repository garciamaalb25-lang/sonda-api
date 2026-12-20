<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeaReportResource extends JsonResource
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
            'water_temperature' => $this->water_temperature,
            'wind_direction' => $this->wind_direction,
            'wave_height' => $this->wave_height,
            'comment' => $this->comment,
            'zone_id' => $this->zone_id,
            'spot_id' => $this->spot_id,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
