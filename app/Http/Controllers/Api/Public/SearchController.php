<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Listing;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;
use Carbon\Carbon;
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

    /**
     * Main search (used by /search page)
     */
    public function search(Request $request)
    {
        $isApi = $request->is('api/*');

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
            !$isApi &&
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
            $request->request->remove('location'); // Remove location to prevent conflicts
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
        $listings = $query->paginate(5)->withQueryString();

        //dd('listings', $listings->items());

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

        return response()->json([
            'meta' => [
                'total'        => $listings->total(),
                'current_page' => $listings->currentPage(),
                'last_page'    => $listings->lastPage(),
                'per_page'     => $listings->perPage(),
            ],
            'listings' => $listings->items(),
            // 🔥 GEO-AWARE DISPLAY CITY
            'display_city' => session('user_city'),
            'markers'  => $listings->map(fn ($l) => [
                'id'    => $l->id,
                'lat'   => $l->latitude,
                'lng'   => $l->longitude,
                'price' => $l->price,
                'title' => $l->custom_service_name,
            ]),
        ]);

        //return view('front-end.search', compact('listings', 'locationText'));
    }

    /**
     * SEO: /{service}
     */
    public function seoService(string $service)
    {
        return $this->search(new Request(['service' => $service]));
    }

    /**
     * SEO: /{service}-in-{location}
     */
    public function seoServiceLocation(string $service, string $location)
    {
        return $this->search(
            new Request(['service' => $service, 'location' => $location])
        );
    }

    /**
     * Autosuggest services
     */
    public function serviceSuggest(Request $request)
    {
        //dd($request->q);
        $services = DB::table('listings')
            ->select('custom_service_name', 'custom_service_slug')
            ->where('custom_service_name', 'LIKE', '%' . $request->q . '%')
            ->distinct()
            ->limit(10)
            ->get();

        return response()->json($services);

    
        /* return DB::table('listings')
            ->select('custom_service_name', 'custom_service_slug')
            ->where('custom_service_name', 'LIKE', '%' . $request->q . '%')
            ->distinct()
            ->limit(10)
            ->get(); */
    }

    /**
     * Autosuggest locations
     */
    public function locationSuggest(Request $request)
    {
        $locations = DB::table('users')
            //->where('city', 'LIKE', '%' . $request->q . '%')
            ->whereRaw('LOWER(city) LIKE ?', ['%' . strtolower($request->q) . '%'])
            ->distinct()
            ->limit(8)
            ->pluck('city');

        return response()->json($locations);
    
        /* return DB::table('users')
            ->select('city')
            ->where('city', 'LIKE', '%' . $request->q . '%')
            ->distinct()
            ->limit(8)
            ->pluck('city'); */
    }
}