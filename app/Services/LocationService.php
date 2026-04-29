<?php
namespace App\Services;


use Stevebauman\Location\Facades\Location;
class LocationService
{
    public function getLocation()
    {
        $position=Location::get();
        if(!$position)
        {
            return null;
        }
        
        return [
            'city' => $position->cityName,
            'lat' => $position->latitude,
            'lng' => $position->longitude,

        ];
    }
}