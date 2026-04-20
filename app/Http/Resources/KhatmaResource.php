<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KhatmaResource extends JsonResource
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
            'reciter_id' => $this->reciter_id,
            'start_surah' => $this->start_surah,
            'end_surah' => $this->end_surah,
            'current_surah' => $this->current_surah,
            'progress' => $this->progress,
            'daily_reading' => $this->daily_reading,
            'start_date' => $this->start_date?->toDateString(),
            'expected_end_date' => $this->expected_end_date?->toDateString(),
            'reminder_time' => $this->reminder_time,
            'status' => $this->status->value,

        ];
    }
}
