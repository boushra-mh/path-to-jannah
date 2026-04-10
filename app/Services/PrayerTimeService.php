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

            $city = $position->city ?? 'Damascus';
            $country = $position->countryName ?? 'Syria';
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
            'api_response' => $response->json()
        ];
    }
}