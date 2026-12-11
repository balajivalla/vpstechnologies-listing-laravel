<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use GuzzleHttp\Client;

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
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $response = Http::withOptions([
            'verify' => false, // 🔥 localhost fix
        ])->timeout(10)->get(
            'https://maps.googleapis.com/maps/api/geocode/json',
            [
                'latlng' => "{$request->lat},{$request->lng}",
                'key'    => config('services.google.maps_server_key'),
            ]
        );

        return response()->json($response->json());
    }
}
