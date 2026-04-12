<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Stevebauman\Location\Facades\Location;

class QiblaController extends Controller
{
    public function index(Request $request)
{
    $lat = $request->input('lat');
    $lng = $request->input('lng');

    if (!$lat || !$lng) {
        return response()->json([
            'error' => 'lat and lng are required'
        ], 400);
    }

    $response = Http::withoutVerifying()->get(
        "https://api.aladhan.com/v1/qibla/$lat/$lng"
    );

    return response()->json([
    'lat' => $lat,
    'lng' => $lng,
    'qibla_direction' => $response['data']['direction']
]);

    }
}
