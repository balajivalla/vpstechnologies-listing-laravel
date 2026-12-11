<?php

namespace App\Http\Controllers\FrontEnd\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Reviews;
class HomeController extends Controller
{
    public function index()
    {
        // Get Approved listings ordered by listing id (latest first)
       /*  $listings = Listing::where('status', 'approved')
                    ->orderBy('price', 'asc')
                    ->limit(8)
                    ->get();

        return view('front-end.home', compact('listings')); */
        $listings = Listing::where('status', 'approved')
                    ->orderBy('price', 'asc')
                    ->limit(8)
                    ->get();

        $avgRating   = Reviews::siteAverageRating();
    	$reviewCount = Reviews::siteReviewsCount();

        return view('front-end.home', compact('listings', 'avgRating', 'reviewCount'));
    }
}
