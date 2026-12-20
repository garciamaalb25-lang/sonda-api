<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeetupResource extends JsonResource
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
            'title' => $this->title,
            'date_time' => $this->date_time,
            'max_participants' => $this->max_participants,
            'min_level' => $this->min_level,
            'status' => $this->status,
            'meeting_point' => $this->meeting_point,
            'description' => $this->description,
            'spot_id' => $this->spot_id,
            'user_id' => $this->user_id,
            'participants_count' => $this->whenCounted('participants'),
            'participants' => UserResource::collection($this->whenLoaded('participants')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
