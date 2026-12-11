<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use GuzzleHttp\Client;

use Illuminate\Support\Facades\Cookie;

class LocationController extends Controller
{
    public function getLocation($pincode)
    {
        try {
            // $response = Http::get("http://api.postalpincode.in/pincode/" . $pincode);
            //dd("Hello");
            $client = new Client(['verify' => false]);
            $client = new \GuzzleHttp\Client([
                'verify' => false,
                'http_version' => 1.1,   // force HTTP/1.1
                'headers' => [
                    'User-Agent' => 'LaravelApp/1.0',
                ],
                'timeout' => 10,
            ]);
            //dd("Hello");
            $response = $client->get("https://api.postalpincode.in/pincode/" . $pincode);
            //dd("Hello");
            //dd($response);
            $data = json_decode($response->getBody(), true);
            
            // if ($response->ok() && isset($response[0]['PostOffice'][0])) {
            //     $postOffice = $response[0]['PostOffice'][0];
            if (isset($data[0]['PostOffice'][0])) {
                $postOffice = $data[0]['PostOffice'][0];

                return response()->json([
                    'state' => $postOffice['State'] ?? null,
                    'city'  => $postOffice['District'] ?? null,
                ]);
            }

            return response()->json(['error' => 'Invalid Pincode'], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch location',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /* public function reverse(Request $request)
    {
        $lat = $request->input('lat');
        $lng = $request->input('lng');

        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        if (!$lat || !$lng) {
            return response()->json([
                'error' => 'Latitude or Longitude missing'
            ], 422);
        }
        $response = Http::get(
            'https://maps.googleapis.com/maps/api/geocode/json',
            [
                'latlng' => "{$request->lat},{$request->lng}",
                'key' => config('services.google.maps_server_key'),
            ]
        );
        return response()->json($response->json());
    }*/

    public function reverse(Request $request)
    {
        /* ------------------------------------
        VALIDATE INPUT
        ------------------------------------ */
        $lat = $request->query('lat');
        $lng = $request->query('lng');

        if (!$lat || !$lng) {
            return response()->json([
                'error' => 'lat and lng are required'
            ], 422);
        }

        /* ------------------------------------
        GOOGLE REVERSE GEOCODE
        ------------------------------------ */
        $response = Http::withOptions([
            'verify' => false, // 🔥 localhost only
        ])->timeout(10)->get(
            'https://maps.googleapis.com/maps/api/geocode/json',
            [
                'latlng' => "{$lat},{$lng}",
                'key'    => config('services.google.maps_server_key'),
            ]
        );

        $data = $response->json();

        if (empty($data['results'])) {
            return response()->json([
                'error' => 'Unable to resolve address'
            ], 422);
        }

        /* ------------------------------------
        INIT VALUES
        ------------------------------------ */
        $colony = null;
        $city   = null;
        $state  = null;

        /* ------------------------------------
        1️⃣ COLONY + STATE (MOST SPECIFIC RESULT)
        ------------------------------------ */
        if (!empty($data['results'][0]['address_components'])) {
            foreach ($data['results'][0]['address_components'] as $component) {

                // Colony / Area
                if (
                    in_array('sublocality_level_1', $component['types']) ||
                    in_array('sublocality_level_2', $component['types']) ||
                    in_array('neighborhood', $component['types'])
                ) {
                    if (!$colony) {
                        $colony = $component['long_name'];
                    }
                }

                // State
                if (in_array('administrative_area_level_1', $component['types'])) {
                    $state = $component['long_name'];
                }
            }
        }

        /* ------------------------------------
        2️⃣ CITY DETECTION (INDIA SAFE)
        Priority:
        - administrative_area_level_3 (Hyderabad)
        - locality
        ------------------------------------ */
        foreach ($data['results'] as $result) {
            foreach ($result['address_components'] as $component) {

                // ✅ BEST for India
                if (in_array('administrative_area_level_3', $component['types'])) {
                    $city = $component['long_name'];
                    break 2;
                }

                // ✅ locality (but avoid colony duplication)
                if (
                    in_array('locality', $component['types']) &&
                    $component['long_name'] !== $colony
                ) {
                    $city = $component['long_name'];
                    break 2;
                }
            }
        }

        /* ------------------------------------
        3️⃣ FINAL FALLBACK — DISTRICT
        ------------------------------------ */
        if (!$city) {
            foreach ($data['results'] as $result) {
                foreach ($result['address_components'] as $component) {
                    if (in_array('administrative_area_level_2', $component['types'])) {
                        $city = $component['long_name'];
                        break 2;
                    }
                }
            }
        }

        /* ------------------------------------
        🔥 STORE IN SESSION (MAIN GOAL)
        ------------------------------------ */
        session([
            'user_lat'    => $lat,
            'user_lng'    => $lng,
            'user_colony' => $colony,
            'user_city'   => $city,
            'user_state'  => $state,
        ]);

        /* ------------------------------------
        FINAL READABLE LOCATION
        ------------------------------------ */
        $location = implode(', ', array_filter([
            $colony,
            $city,
            $state
        ]));

        /* ------------------------------------
        RESPONSE
        ------------------------------------ */
        return response()->json([
            'location' => $location,
            'colony'   => $colony,
            'city'     => $city,
            'state'    => $state,
            'lat'      => $lat,
            'lng'      => $lng,
        ]);
    }


    /* public function reverse(Request $request)
    {
        // ✅ Get query parameters safely
        $lat = $request->query('lat');
        $lng = $request->query('lng');

        // OR (both are valid)
        // $lat = $request->lat;
        // $lng = $request->lng;

        //dd($lat, $lng);

        // ✅ Validate
        if (!$lat || !$lng) {
            return response()->json([
                'error' => 'lat and lng are required'
            ], 422);
        }

        /* $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]); *

        $response = Http::withOptions([
            'verify' => false, // 🔥 localhost fix
        ])->timeout(10)->get(
            'https://maps.googleapis.com/maps/api/geocode/json',
            [
                'latlng' => "{$request->lat},{$request->lng}",
                'key'    => config('services.google.maps_server_key'),
            ]
        );

        $data = $response->json();

        $colony = null;
        $city   = null;
        $state  = null;

        /* *
         * 1️⃣ First pass: get colony & state from most specific result
         *
        if (!empty($data['results'][0]['address_components'])) {
            foreach ($data['results'][0]['address_components'] as $component) {

                if (in_array('sublocality_level_1', $component['types']) ||
                    in_array('sublocality_level_2', $component['types'])) {
                    $colony = $component['long_name'];
                }

                if (in_array('administrative_area_level_1', $component['types'])) {
                    $state = $component['long_name'];
                }
            }
        }

        /* *
         * 2️⃣ Second pass: find the REAL city (Hyderabad)
         * Search ALL results, not just results[0]
         *
        foreach ($data['results'] as $result) {
            foreach ($result['address_components'] as $component) {

                if (in_array('locality', $component['types'])) {

                    // Ignore locality if it's same as colony
                    if ($component['long_name'] !== $colony) {
                        $city = $component['long_name'];
                        break 2;
                    }
                }
            }
        }

        /* *
         * 3️⃣ Fallback: district-level city (rare edge cases)
         *
        if (!$city) {
            foreach ($data['results'] as $result) {
                foreach ($result['address_components'] as $component) {
                    if (in_array('administrative_area_level_2', $component['types'])) {
                        $city = $component['long_name'];
                        break 2;
                    }
                }
            }
        }

        /* *
         * Build final label
         *
        $location = implode(', ', array_filter([$colony, $city, $state]));

        return response()->json([
            'location' => $location,
            'colony'   => $colony,
            'city'     => $city,
            'state'    => $state,
        ])->cookie(
            'lat',
            $lat,
            60,
            '/',
            'localhost',
            true,   // Secure (REQUIRED for SameSite=None)
            false,  // HttpOnly (false so JS can read)
            false,  // Raw
            'None'  // SameSite=None (🔥 REQUIRED)
        )
        ->cookie(
            'lng',
            $lng,
            60,
            '/',
            'localhost',
            true,
            false,
            false,
            'None'
        );


        $data = $response->json();

        $colony = null;
        $area   = null;
        $state  = null;

        if (!empty($data['results'][0]['address_components'])) {
            foreach ($data['results'][0]['address_components'] as $component) {

                // Colony / Local area
                if (in_array('sublocality_level_2', $component['types']) ||
                    in_array('sublocality_level_1', $component['types'])) {
                    $colony = $component['long_name'];
                }

                // City / Area
                if (in_array('locality', $component['types'])) {
                    $area = $component['long_name'];
                }

                // State
                if (in_array('administrative_area_level_1', $component['types'])) {
                    $state = $component['long_name'];
                }
            }
        }

        // Build final label safely
        $locationParts = array_filter([$colony, $area, $state]);
        $locationLabel = implode(', ', $locationParts);

        // Cookie::queue('lat', $lat, 60); // 60 minutes
        // Cookie::queue('lng', $lng, 60);

        return response()->json([
            'location' => $locationLabel ?: 'My Location',
            'colony'   => $colony,
            'area'     => $area,
            'state'    => $state,
            'lat'      => $request->lat,
            'lng'      => $request->lng,
        ])->cookie('lat', $lat, 60)
          ->cookie('lng', $lng, 60);

        //return $response->json();
        //return response()->json($response->json());
    } */
}
