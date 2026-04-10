<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrayerTimeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       return [
            'location' => [
                'city' => $this['city'],
                'country' => $this['country'],
            ],
            'prayer_times' => $this['api_response']
        ];
    }
}
