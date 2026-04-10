<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Http;

use App\Http\Requests\PrayerTimeRequest;
use App\Http\Resources\PrayerTimeResource;
use App\Services\PrayerTimeService;

class PrayerTimesController extends Controller
{
    public function __construct(
        private PrayerTimeService $service
    ) {}

    public function index(PrayerTimeRequest $request)
    {
        $data = $this->service->getTimes(
            $request->validated(),
            $request->ip()
        );

        return new PrayerTimeResource($data);
    }
}
