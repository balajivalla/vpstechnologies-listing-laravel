<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\State;
use App\Models\City;
use App\Models\Mandal;

class LocationController extends Controller
{
    public function getCities($state_id)
    {
        return City::where('state_id', $state_id)->get();
    }

    public function getMandals($city_id)
    {
        return Mandal::where('city_id', $city_id)->get();
    }
}