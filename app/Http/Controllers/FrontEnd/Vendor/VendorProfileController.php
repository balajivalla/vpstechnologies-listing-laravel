<?php

namespace App\Http\Controllers\FrontEnd\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorAvailability;
use App\Models\Listing;
use App\Models\Album;
//use mindtwo\Appointable\Models\Appointment;
use App\Models\Appointment;
use App\Models\ListingPortfolioImage;

use App\Models\ListingDailyAnalytics;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;   

use App\Models\Category;
use Illuminate\Support\Str;

use mindtwo\Appointable\Enums\AppointmentStatus;

class VendorProfileController extends Controller
{
    public function index($city, $category, $profile)
    {
       // 1. Validate category (Photographers, Editors, etc.)
            $categoryModel = Category::whereRaw(
                'LOWER(name) = ?',
                [strtolower(str_replace('-', ' ', $category))]
            )->firstOrFail();

            // 2. Extract vendor_id & listing_id from slug
            $parts = explode('-', $profile);

            $listing_id = (int) array_pop($parts);
            $id  = (int) array_pop($parts);

            // 3. Fetch listing (with city check)
            $listing = Listing::with([
                'albums',
                'reviews' => function ($q) {
                    $q->where('is_approved', true)->latest();
                },
                'reviews.user',
                'vendor'
            ])
            ->where('id', $listing_id)
            ->where('vendor_id', $id)
            ->where('category_id', $categoryModel->id)
            ->whereRaw('LOWER(city) = ?', [strtolower(str_replace('-', ' ', $city))])
            ->firstOrFail();

            $availabilities = VendorAvailability::where('vendor_id', $id)->get();
            // $listing = Listing::with('albums')->where('vendor_id', $id)->where('id', $listing_id)->first();

            // 5. Enforce canonical SEO URL (optional but recommended)
           /*  $expectedPath =
                Str::slug($categoryModel->name) . '/' .
                Str::slug($listing->city) . '/' .
                Str::slug($listing->vendor->name) . '-' .
                $id . '-' . $listing_id;

            abort_if(request()->path() !== $expectedPath, 404); */

            $expectedPath =
                Str::slug($listing->city).'/'
                .Str::slug($categoryModel->name).'/'
                .Str::slug($listing->vendor->name)
                .'-'.$id.'-'.$listing_id;

            abort_if(request()->path() !== $expectedPath, 404);
            
        /*vijaya on 03-Jan-2026 start*/
            /*$listing = Listing::with([
                'albums',
                'reviews.user' // approved only
            ])->where('vendor_id', $id)
              ->where('id', $listing_id)
              ->first();*/
                /*vijaya on 18-Dec-2025 end*/

         
            $userReview = null;

            if (auth()->check()) {
                $userReview = $listing->allReviews()
                    ->where('user_id', auth()->id())
                    ->whereNull('deleted_at')
                    ->first();
            }
                    
            
           // dd($userReview);
         /*vijaya on 03-Jan-2026 ends*/
                
        $bookedSlots = Appointment::select('start_date as date', 'session_type', 'start_time','end_time')->where('invitee_id', $id)
                       ->where('status', '!=', AppointmentStatus::Declined->value)
                       ->groupBy('start_date', 'session_type', 'start_time', 'end_time')
                       ->orderBy('start_date', 'desc')
                       ->get();
        //dd($bookedSlots);
        // Roopesh Krishna 01-Dec-2025
            $users = \App\Models\User::find($id); // fetch the vendor/user

            // Prepare languages array
            $users->languages_array = $users->languages 
                ? array_map('trim', explode(',', $users->languages)) 
                : [];

        // Roopesh Krishna 01-Dec-2025 end

        // Roopesh Krishna 07-Dec-2025 Start
        $portfolioImages = ListingPortfolioImage::where('listing_id', $listing_id)->get();
        // Roopesh Krishna 07-Dec-2025 End


        //dd($listing);

        //Increment views
        $listing_for_page_views = Listing::with('vendor')->findOrFail($listing_id);

        $today = Carbon::today()->toDateString();
        $viewerId = auth()->id();              // null if guest
        $viewerIp = request()->ip();

        //  Exclude vendor's own views
        if ($viewerId && $viewerId == $listing_for_page_views->vendor_id) {
            return view('front-end.vendor-details.profile.vendor-profile', compact('listing', 'availabilities', 'bookedSlots', 'users','portfolioImages','userReview')); 
        }

        // Unique view key (user OR IP)
        $uniqueKey = $viewerId
            ? "listing_view_{$listing_id}_user_{$viewerId}_{$today}"
            : "listing_view_{$listing_id}_ip_{$viewerIp}_{$today}";
        
        // Count only once per day
        if (!cache()->has($uniqueKey)) {

            $analytics = ListingDailyAnalytics::firstOrCreate(
                [
                    'listing_id' => $listing_id,
                    'date'       => $today,
                ],
                [
                    'views'      => 0,
                    //'reviews'    => 0,
                    //'bookmarks'  => 0,
                ]
            );

            $analytics->increment('views');

            // Store unique key for 24 hours
            cache()->put($uniqueKey, true, now()->addDay());
        }
        
        /* $sessionKey = "listing_viewed_{$listing_id}_{$today}";

        if (!session()->has($sessionKey)) {

            ListingDailyAnalytics::updateOrCreate(
                [
                    'listing_id' => $listing_id,
                    'date'       => $today,
                ],
                [
                    'views' => DB::raw('views + 1'),
                ]
            );

            session()->put($sessionKey, true);
        } */
        //dd($bookedSlots);
        return view('front-end.vendor-details.profile.vendor-profile', compact('listing', 'availabilities', 'bookedSlots', 'users','portfolioImages','userReview')); 
    }

    // Show album grid on listing page
    public function albums($listing_id)
    {
        $listing = Listing::with('albums')->findOrFail($listing_id);

        return view('frontend.albums.index', compact('listing'));
    }

    public function albumShow($listing_id, $album_id)
    {
        $listing = Listing::with('albums.photos')->findOrFail($listing_id);
        $album = Album::with('photos')->findOrFail($album_id);

        return view('front-end.vendor-details.albums.show', compact('listing', 'album'));
    }
}