<?php
namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Http;

use App\Models\State;
use App\Models\City;

class SearchController extends Controller
{
    private function detectStateFromLocation(string $location): ?string
    {
        $location = Str::lower($location);

        // Normalize: hyphen & comma → space
        $location = str_replace(['-', ','], ' ', $location);

        // Split into words
        $words = collect(preg_split('/\s+/', $location))
            ->filter()
            ->values();

        // Load states
        $states = State::select('name')->get();

        foreach ($states as $state) {

            $stateWords = collect(
                preg_split('/\s+/', Str::lower($state->name))
            );

            // ✅ ALL state words must exist in location
            if ($stateWords->every(fn ($w) => $words->contains($w))) {
                return $state->name; // exact DB value
            }
        }

        return null;
    }

    private function detectCityFromLocation(string $location): ?array
    {
        $location = Str::lower($location);
        $location = str_replace(['-', ','], ' ', $location);

        $words = collect(preg_split('/\s+/', $location))
            ->filter()
            ->values();

        // Load cities with their state
        $cities = City::with('state')->get();

        foreach ($cities as $city) {

            $cityWords = collect(
                preg_split('/\s+/', Str::lower($city->name))
            );

            // ✅ ALL city words must exist in URL
            if ($cityWords->every(fn ($w) => $words->contains($w))) {
                return [
                    'city'  => $city->name,
                    'state' => $city->state?->name,
                ];
            }
        }

        return null;
    }

    /* function detectLocationFromSlug(string $slug): array
    {
        // Normalize
        $parts = explode('-', strtolower($slug));

        // Load states & cities (cache recommended)
        $states = State::select('id', 'name')
            ->get()
            ->mapWithKeys(fn ($s) => [strtolower($s->name) => $s->id])
            ->toArray();

        $cities = City::select('id', 'state_id', 'name')
            ->get()
            ->map(fn ($c) => [
                'id'       => $c->id,
                'state_id' => $c->state_id,
                'name'     => strtolower($c->name),
            ])
            ->toArray();

        $detectedState = null;
        $detectedCity  = null;
        $areaParts     = [];

        foreach ($parts as $part) {

            $word = str_replace('-', ' ', $part);

            // ✅ STATE MATCH
            if (isset($states[$word])) {
                $detectedState = [
                    'id'   => $states[$word],
                    'name' => $word
                ];
                continue;
            }

            // ✅ CITY MATCH
            foreach ($cities as $city) {
                if ($city['name'] === $word) {
                    $detectedCity = [
                        'id'       => $city['id'],
                        'state_id' => $city['state_id'],
                        'name'     => $word
                    ];
                    continue 2;
                }
            }

            // ✅ AREA (fallback)
            $areaParts[] = $word;
        }

        return [
            'state' => $detectedState,
            'city'  => $detectedCity,
            'area'  => trim(implode(' ', $areaParts))
        ];
    } */

    public function index(Request $request)
    {
        //dd($request->all());
        // ✅ Normalize service input (typed vs selected)
        if (!$request->filled('service') && $request->filled('service_text')) {
            $request->merge([
                'service' => $request->service_text
            ]);
        }

        /* ---------------------------------
        SERVICE SLUG
        --------------------------------- */
        $serviceSlug = $request->filled('service')
            ? Str::slug($request->service)
            : null;

        $hasAdvancedFilters =
            ($request->min_price && $request->min_price != 0) ||
            ($request->max_price && $request->max_price != 85000) ||
            $request->filled('rating') ||
            $request->filled('verified') ||
            $request->filled('date');

        /* ---------------------------------
        SEO REDIRECT
        --------------------------------- */
        if (
            $request->routeIs('search') &&
            $request->filled('service') &&
            !$hasAdvancedFilters
        ) {

            // 🚫 1️⃣ GEO SESSION ACTIVE → skip SEO redirect
            if (session()->has('user_lat') && session()->has('user_lng')) {
                // Do nothing → continue normal /search flow
            }

            // 🌍 2️⃣ SERVICE + LOCATION → SEO LOCATION PAGE
            elseif ($request->filled('location')) {

                return redirect()->route('seo.search.location', [
                    'service'  => Str::slug($request->service),
                    'location' => Str::slug($request->location),
                ]);
            }

            // 🔍 3️⃣ SERVICE ONLY → SEO SERVICE PAGE
            else {
                return redirect()->route('seo.search.service', [
                    'service' => Str::slug($request->service),
                ]);
            }
        }

        /* ---------------------------------
        BASE QUERY
        --------------------------------- */
        $query = Listing::query()
            ->where('status', 'approved')
            ->with(['portfolioImage', 'reviews'])
            ->withCount([
                'reviews as reviews_count' => fn ($q) => $q->where('is_approved', 1),
            ])
            ->withAvg([
                'reviews as avg_rating' => fn ($q) => $q->where('is_approved', 1),
            ], 'rating');

        /* ---------------------------------
        SERVICE FILTER
        --------------------------------- */
        if ($serviceSlug) {
            $query->where(function ($q) use ($serviceSlug) {
                $q->where('custom_service_slug', $serviceSlug)
                //->orWhere('custom_service_name', 'like', '%' . str_replace('-', ' ', $serviceSlug) . '%');
                ->orWhereRaw('LOWER(custom_service_name) LIKE ?', ['%' . str_replace('-', ' ', strtolower($serviceSlug)) . '%']);
            });
        }

        /* ---------------------------------
        CATEGORY FILTER
        --------------------------------- */
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        /* ---------------------------------
        GEO LOCATION FILTER (SESSION FIRST)
        --------------------------------- */
        if (session()->has('user_lat') && session()->has('user_lng')) {

            $lat = session('user_lat');
            $lng = session('user_lng');
            $radius = 100; // KM

            $query->whereNotNull(['latitude', 'longitude'])
                ->select('listings.*')
                ->addSelect(DB::raw("
                    (6371 * acos(
                        cos(radians($lat)) *
                        cos(radians(latitude)) *
                        cos(radians(longitude) - radians($lng)) +
                        sin(radians($lat)) *
                        sin(radians(latitude))
                    )) AS distance
                "))
                ->having('distance', '<=', $radius)
                ->orderBy('distance');

        } elseif ($request->filled('location')) {
                    
            $locationRaw = is_array($request->location)
                ? collect($request->location)->implode(' ')
                : $request->location;

            $locationRaw = Str::lower(trim($locationRaw));
            $locationRaw = str_replace(['-', ','], ' ', $locationRaw);

            // 1️⃣ Detect STATE
            $state = $this->detectStateFromLocation($locationRaw);

            // 2️⃣ Detect FULL CITY (multi-word safe)
            $city = $this->detectCityFromLocation($locationRaw);

            // 3️⃣ Apply STRICT filters
            if ($state) {
                $query->where('state', $state);
            }

            if ($city) {
                // ✅ Exact city match (BEST)
                $query->where('city', $city);
            }
            else {
                // 🔁 Fallback to partial matching
                $words = collect(preg_split('/\s+/', $locationRaw))
                    ->filter(fn ($w) => strlen($w) > 2)
                    ->unique();

                if ($state) {
                    $stateWords = collect(preg_split('/\s+/', Str::lower($state)));
                    $words = $words->reject(fn ($w) => $stateWords->contains($w));
                }

                if ($words->isNotEmpty()) {
                    $query->where(function ($q) use ($words) {
                        foreach ($words as $word) {
                            $q->orWhere('city', 'like', "%{$word}%")
                            ->orWhere('area', 'like', "%{$word}%")
                            ->orWhere('colony', 'like', "%{$word}%");
                        }
                    });
                }
            }

            /* $query->where(function ($q) use ($locationParts) {
                foreach ($locationParts as $part) {
                    //$q->orWhere('state', 'like', "%{$part}%")
                    $q->orWhere('city', 'like', "%{$part}%")
                    ->orWhere('area', 'like', "%{$part}%")
                    ->orWhere('colony', 'like', "%{$part}%");
                    //->orWhere('address', 'like', "%{$part}%");
                }
            }); */
        }

        // $listings = $query->paginate(10)->withQueryString();

        // dd($listings);

        /* ---------------------------------
        DATE AVAILABILITY
        --------------------------------- */
        if ($request->filled('date')) {
            $selectedDate = Carbon::parse($request->date)->toDateString();

            $nowIst = Carbon::now('Asia/Kolkata');
            $today  = $nowIst->toDateString();
            $time   = $nowIst->format('H:i');

            if ($selectedDate < $today) {
                abort(422, 'Date cannot be in the past.');
            }

            $query->whereHas('vendorAvailabilities', function ($avail) use ($selectedDate, $today, $time) {
                $avail->whereDate('start_date', $selectedDate)
                    ->when($selectedDate === $today, function ($q) use ($time) {
                        $q->whereTime('start_time', '>', $time);
                    })

                    ->whereDoesntHave('appointments', function ($booked) {
                        $booked->whereColumn('appointments.invitee_id', 'vendor_availabilities.vendor_id')
                            ->whereColumn('appointments.start_date', 'vendor_availabilities.start_date')
                            ->where(function ($overlap) {
                                $overlap
                                    ->whereColumn('appointments.start_time', '<', 'vendor_availabilities.end_time')
                                    ->whereColumn('appointments.end_time', '>', 'vendor_availabilities.start_time');
                            });
                    });
            });
        }

        // $listings = $query->paginate(10)->withQueryString();

        // dd($listings);

        /* ---------------------------------
        PRICE FILTER
        --------------------------------- */
        $min = (int) ($request->input('min_price', 0));
        $max = (int) ($request->input('max_price', 85000));

        $query->whereBetween('price', [$min, $max]);
        
        // $query->whereBetween(
        //     'price',
        //     [(int) $request->min_price ?? 0, (int) $request->max_price ?? 85000]
        // );

        // $listings = $query->paginate(10)->withQueryString();

        // dd($listings);

        /* ---------------------------------
        RATING FILTER
        --------------------------------- */
        if ($request->filled('rating')) {
            $query->having('avg_rating', '>=', $request->rating);
        }

        /* ---------------------------------
        VERIFIED FILTER
        --------------------------------- */
        if ($request->boolean('verified')) {
            $query->whereNotNull('location_verified_by')
                ->whereHas('vendor', function ($q) {
                    $q->where('is_email_verified', 1)
                        ->where('is_phone_verified', 1)
                        ->where('is_aadhar_verified', 1);
                });
        }

        /* ---------------------------------
        SORTING (ONLY IF NOT DISTANCE)
        --------------------------------- */
        if (!$query->getQuery()->orders) {
            match ($request->sort) {
                'price_low'  => $query->orderBy('price', 'asc'),
                'price_high' => $query->orderBy('price', 'desc'),
                'rating'     => $query->orderByDesc('avg_rating'),
                'reviews'    => $query->orderByDesc('reviews_count'),
                default      => $query->latest(),
            };
        }

        /* ---------------------------------
        PAGINATION
        --------------------------------- */
        $listings = $query->paginate(10)->withQueryString();

        //dd($listings);
        /* ---------------------------------
        AJAX RESPONSE
        --------------------------------- */
        if ($request->ajax()) {
            return response()->json([
                'html' => view('front-end.partials.listings', compact('listings'))->render(),
                'markers' => $listings->map(fn ($l) => [
                    'id'    => $l->id,
                    'lat'   => $l->latitude,
                    'lng'   => $l->longitude,
                    'price'=> $l->price,
                ]),
            ]);
        }

        $locationText = '';

        if (is_array($request->location)) {
            $locationText = collect($request->location)
                ->filter()
                ->implode(', ');
        } else {
            $locationText = $request->location;
        }

        return view('front-end.search', compact('listings', 'locationText'));
    }

    public function seoSearch(Request $request, $service, $location = null)
    {
        $serviceSlug  = Str::slug($service);
        $locationSlug = $location ? Str::slug($location) : null;

        $locationText = $locationSlug
            ? str_replace('-', ' ', Str::lower($locationSlug))
            : null;

        // Detect state from URL
        $stateFromUrl = $locationText
            ? $this->detectStateFromLocation($locationText)
            : null;

        // Detect city + its real state
        $cityMatch = $locationText
            ? $this->detectCityFromLocation($locationText)
            : null;

        /**
         * 🚨 CITY–STATE MISMATCH
         * Example:
         * Hyderabad + Andhra Pradesh ❌
         */
        if (
            is_array($cityMatch) &&
            $stateFromUrl &&
            $cityMatch['state'] &&
            $cityMatch['state'] !== $stateFromUrl
        ) {
            return redirect()->route('seo.search.location', [
                'service'  => $serviceSlug,
                'location' => Str::slug(
                    $cityMatch['city'] . ' ' . $cityMatch['state']
                ),
            ]);
        }

        // Pass normalized data to index()
        $request->merge([
            'service'  => $serviceSlug,
            'location' => $locationText,
        ]);

        return $this->index($request);
    }
    
    /* public function seoSearch(Request $request, $service, $location = null)
    {
        $service = Str::slug($service);
        $locationSlug = $location ? Str::slug($location) : null;

        $loc = $locationSlug ? detectLocationFromSlug($locationSlug) : null;

        $listing = Listing::where(function ($q) use ($service) {
                $q->where('custom_service_slug', $service)
                ->orWhere('custom_service_name', 'like', "%{$service}%");
            })
            ->firstOrFail();

        $request->merge([
            'service'     => $service,
            'category_id' => $listing->category_id,
            'location'    => $loc, // 👈 array
        ]);

        return $this->index($request);
    } */

    /* public function index(Request $request)
    {
        /* dd('service:', $request->filled('service') ? $request->service : null,
         'location:', $request->filled('location') ? $request->location : null); *
        $serviceSlug = $request->filled('service') ? Str::slug($request->service) : null;
        //dd('serviceSlug',$serviceSlug);

        $hasAdvancedFilters =
            ($request->min_price && $request->min_price != 0) ||
            ($request->max_price && $request->max_price != 85000) ||
            $request->filled('rating') ||
            $request->filled('verified') ||
            $request->filled('date');

        if (
            $request->routeIs('search') &&
            $request->filled('service') &&
            !$hasAdvancedFilters
        ) {
            //dd('redirecting to seo url');
            if ($request->filled('location')) {
                return redirect()->route('seo.search.location', [
                    'service'  => $request->service,
                    'location' => Str::slug($request->location),
                ]);
            }

            return redirect()->route('seo.search.service', [
                'service' => $request->service,
            ]);
        }

        $fallbackMessage = [];

        $query = Listing::query()
            ->where('status', 'approved')
            ->with(['portfolioImage', 'reviews'])
            ->withCount([
                'reviews as reviews_count' => fn ($q) => $q->where('is_approved', 1),
            ])
            ->withAvg([
                'reviews as avg_rating' => fn ($q) => $q->where('is_approved', 1),
            ], 'rating');
        

            if ($serviceSlug) {
                //$query->where('custom_service_slug', $serviceSlug);
                $query->where(function ($q) use ($serviceSlug) {
                    $q->where('custom_service_slug', $serviceSlug)
                      ->orWhere('custom_service_name', 'like', "%{$serviceSlug}%");
                });
            }

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            if (
                session()->has('user_lat') &&
                session()->has('user_lng')
            ) {
                $lat = session('user_lat');
                $lng = session('user_lng');
                $radius = 10; // KM

                //  ADD HERE
                $query->whereNotNull(['latitude', 'longitude']);

                $query
                ->select('listings.*') // ensure base columns only once
                ->addSelect(\DB::raw("
                    (6371 * acos(
                        cos(radians($lat)) *
                        cos(radians(latitude)) *
                        cos(radians(longitude) - radians($lng)) +
                        sin(radians($lat)) *
                        sin(radians(latitude))
                    )) AS distance
                "))
                ->having('distance', '<=', $radius)
                ->orderBy('distance');
            }elseif (
                $request->filled('location') &&
                !(session()->has('user_lat') && session()->has('user_lng'))
            ) {
                /* Balaji 27-Dec-2025 Start *
                $locationParts = collect(explode(',', $request->location))
                    ->map(fn($v) => trim($v))
                    ->filter(); // remove empty values
                
                $query->where(function ($q) use ($locationParts) {

                    foreach ($locationParts as $part) {

                        $q->orWhere('state', 'like', "%{$part}%")
                        ->orWhere('city', 'like', "%{$part}%")
                        ->orWhere('area', 'like', "%{$part}%")
                        ->orWhere('colony', 'like', "%{$part}%")
                        ->orWhere('address', 'like', "%{$part}%");
                    }

                });
                /* Balaji 27-Dec-2025 End *
            }
            /* Balaji 26-Dec-2025 End *

            /* if ($request->filled('location')) {
                $query->where('city', 'like', '%' . $request->location . '%');
            } *

        if ($request->filled('date')) {
            $selectedDate = Carbon::parse($request->date)->toDateString();

            $nowIst = Carbon::now('Asia/Kolkata');
            $today  = $nowIst->toDateString();
            $time   = $nowIst->format('H:i');

            if ($selectedDate < $today) {
                abort(422, 'Date cannot be in the past.');
            }

            $query->whereHas('vendorAvailabilities', function ($avail) use ($selectedDate, $today, $time) {
                $avail->whereDate('start_date', $selectedDate)
                    ->when($selectedDate === $today, function ($q) use ($time) {
                        $q->whereTime('start_time', '>', $time);
                    })

                    ->whereDoesntHave('appointments', function ($booked) {
                        $booked->whereColumn('appointments.invitee_id', 'vendor_availabilities.vendor_id')
                            ->whereColumn('appointments.start_date', 'vendor_availabilities.start_date')
                            ->where(function ($overlap) {
                                $overlap
                                    ->whereColumn('appointments.start_time', '<', 'vendor_availabilities.end_time')
                                    ->whereColumn('appointments.end_time', '>', 'vendor_availabilities.start_time');
                            });
                    });
            });
        }

        $min = (int) $request->input('min_price', 0);
        $max = (int) $request->input('max_price', 85000);

        $query->whereBetween('price', [$min, $max]);

        if ($request->filled('rating')) {
            $query->having('avg_rating', '>=', $request->rating);
        }


        if ($request->boolean('verified')) {
            $query->whereNotNull('location_verified_by')
                ->whereHas('vendor', function ($q) {
                    $q->where('is_email_verified', 1)
                    ->where('is_phone_verified', 1)
                    ->where('is_aadhar_verified', 1);
                });
        }

        /* match ($request->sort) {
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'rating'     => $query->orderByDesc('avg_rating'),
            'reviews'    => $query->orderByDesc('reviews_count'),
            default      => $query->latest(),
        }; *

        // SORTING
        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_low' => $query->orderBy('price', 'asc'),
                'price_high' => $query->orderBy('price', 'desc'),
                'rating' => $query->orderByDesc('avg_rating'),
                'reviews' => $query->orderByDesc('reviews_count'),
                default => $query->latest(),
            };
        } else {
            // ⚠️ Only apply latest() if distance sorting NOT used
            if (!$query->getQuery()->orders) {
                $query->latest();
            }
        }

        $listings = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            //dd('ajax called');
            return response()->json([
                'html' => view('front-end.partials.listings', compact('listings'))->render(),
                'markers' => $listings->map(fn ($l) => [
                    'id'    => $l->id,
                    'lat'   => $l->latitude,
                    'lng'   => $l->longitude,
                    'title' => $l->title,
                    'price' => $l->price,
                ]),
            ]);
        }

        //dd(request()->path(), request()->all(), $request->routeIs('search'));

        return view('front-end.search', compact('listings'));

        if (isset($fallbackMessage)) {
            return view('front-end.search', compact('listings', 'fallbackMessage'));
        }else{
            return view('front-end.search', compact('listings'));
        }
    }
    //vijaya added on 08-JAN-2025 starts
    public function seoSearch(Request $request, $service, $location = null)
    {
        //dd('seoSearch called', $service, $location);
        // Always slug-safe
        $service = Str::slug($service);
        //dd('service',$service);
        $location = $location ? Str::slug($location) : null;
        //dd('location',$location);
        /* $listing = Listing::with('category')
            ->where('custom_service_slug', $service)
            ->firstOrFail(); 
        dd('listing',$listing); *

        $locationSlug = $request->location; // shanthi-nagar-hyderabad-telangana

        $location = detectLocationFromSlug($locationSlug);

        $listing = Listing::with('category')
                    ->where('custom_service_slug', $service)
                    ->orWhere('custom_service_name', 'like', "%{$service}%")
                    ->first();
        $request->merge([
            'service'     => $service,
            'category_id' => $listing->category_id,
            'location'    => $location,
        ]);

        return $this->index($request);
    } */

    public function serviceSuggest(Request $request)
    {
        return DB::table('listings')
            ->select('custom_service_name', 'custom_service_slug')
            ->where('custom_service_name', 'LIKE', '%' . $request->q . '%')
            ->distinct()
            ->limit(10)
            ->get();
    }

    public function locationSuggest(Request $request)
    {
        return DB::table('users')
            ->select('city')
            ->where('city', 'LIKE', '%' . $request->q . '%')
            ->distinct()
            ->limit(8)
            ->pluck('city');
    }

    //vijaya added on 08-JAN-2025 ends
}