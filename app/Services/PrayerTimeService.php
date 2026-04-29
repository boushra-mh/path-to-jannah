<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Stevebauman\Location\Facades\Location;

class PrayerTimeService
{
    public function getTimes($data, $ip)
    {
        $city = null;
        $country = null;

        if ($data['type'] === 'manual') {
            $city = $data['city'];
            $country = $data['country'];
        }

        if ($data['type'] === 'auto') {
            $position = Location::get($ip);

            if ($position) {
                $city = $position->cityName;
                $country = $position->countryName;
            } else {
                $city = 'Damascus';
                $country = 'Syria';
            }
        }

        $response = Http::withoutVerifying()->get(
            'https://api.aladhan.com/v1/timingsByCity',
            [
                'city' => $city,
                'country' => $country,
                'method' => 2
            ]
        );

        return [
            'city' => $city,
            'country' => $country,
            'timings' => $response['data']['timings'] ?? []
        ];
    }

    public function getQibla($lat, $lng)
    {
        if (!$lat || !$lng) {
            throw new \InvalidArgumentException('lat and lng are required');
        }

        $response = Http::withoutVerifying()->get(
            "https://api.aladhan.com/v1/qibla/$lat/$lng"
        );

        return [
            'lat' => $lat,
            'lng' => $lng,
            'direction' => $response['data']['direction'] ?? null
        ];
    }
}