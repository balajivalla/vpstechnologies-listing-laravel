<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Reviews;

class SiteRatingsController extends Controller
{
     public function stats()
    {
        return response()->json([
            'average_rating' => Reviews::siteAverageRating(),
            'reviews_count'  => Reviews::siteReviewsCount()
        ]);
    }
}