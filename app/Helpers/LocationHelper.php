<?php

use App\Models\State;
use App\Models\City;
use Illuminate\Support\Str;

if (!function_exists('detectLocationFromSlug')) {

    function detectLocationFromSlug(string $slug): array
    {
        // shanthi-nagar-hyderabad-telangana
        $parts = collect(explode('-', $slug))
            ->map(fn ($p) => Str::title(str_replace('-', ' ', $p)));

        $state = State::whereIn('name', $parts)->first();
        $city  = City::whereIn('name', $parts)->first();

        return [
            'state' => $state?->name,
            'city'  => $city?->name,
            'raw'   => $parts->implode(' '), // fallback text
        ];
    }
}