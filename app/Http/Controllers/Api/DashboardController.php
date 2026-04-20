<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Helpers\ApiResponse;
use App\Http\Resources\KhatmaResource;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $data = $this->dashboardService->getDashboardData();

        return ApiResponse::success([
            'active_khatma' => $data['active_khatma'] 
                ? new KhatmaResource($data['active_khatma']) 
                : null,

            'progress' => $data['progress'],
            'current_surah' => $data['current_surah'],
        ]);
    }
}