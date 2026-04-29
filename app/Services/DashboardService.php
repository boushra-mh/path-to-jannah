<?php

namespace App\Services;

use App\Enums\KhatmaStatus;
use App\Models\Khatma;
use App\Services\LocationService;
use App\Services\PrayerTimeService;

class DashboardService
{
    protected $prayertimeService;
    protected $locationService;

    public function __construct(PrayerTimeService $prayertimeService, LocationService $locationService)
    {
        $this->prayertimeService = $prayertimeService;
        $this->locationService = $locationService;
    }

    public function getDashboardData($request)
    {
        $khatma = Khatma::where('status', KhatmaStatus::ACTIVE)->latest()->first();
        $location = $this->locationService->getLocation();
        if (!$location) {
            return [
                'active_khatma' => $khatma,
                'progress' => $khatma?->progress ?? 0,
                'location' => null
            ];
        }
        $prayer = $this->prayertimeService->getTimes(['type' => 'auto'],
            $request->ip());
        $qibla = $this->prayertimeService->getQibla(
            $location['lat'],
            $location['lng']
        );

        return [
            'active_khatma' => $khatma,
            'progress' => $khatma?->progress ?? 0,
            'location' => $location,
            'qibla[direction]' => $qibla,
            'prayer_times' => $prayer,
        ];
    }
}
