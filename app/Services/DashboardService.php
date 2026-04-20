<?php

namespace App\Services;

use App\Models\Khatma;
use App\Enums\KhatmaStatus;

class DashboardService
{
    public function getDashboardData()
    {
        $khatma = Khatma::where('status', KhatmaStatus::ACTIVE)->latest()->first();

        return [
            'active_khatma' => $khatma,
            'progress' => $khatma?->progress ?? 0,
            'current_surah' => $khatma?->current_surah,
        ];
    }

}