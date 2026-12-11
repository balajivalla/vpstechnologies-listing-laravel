<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;

class StaffDashboardController extends Controller
{
    public function index()
    {
        //dd("Hello");
        return view('dashboards.staff'); // Create this Blade view
    }
}
