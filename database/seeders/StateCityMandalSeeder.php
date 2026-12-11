<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\City;
use App\Models\Mandal;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class StateCityMandalSeeder extends Seeder
{
    public function run(): void
    {
        //$path = database_path('seeders/data/state_district_mandals.json');
        $path = database_path('seeders/data');
        //$data = json_decode(file_get_contents($path), true);

        // Get all India JSON files (india_partX.json)
        $files = File::glob($path . '/india_part*.json');

        $mergedData = [];

        // -----------------------------
        // Merge all JSON files together
        // -----------------------------
        foreach ($files as $file) {

            $json = json_decode(File::get($file), true);

            if (!is_array($json)) {
                continue;
            }

            // Merge by state
            foreach ($json as $stateName => $districts) {

                if (!isset($mergedData[$stateName])) {
                    $mergedData[$stateName] = [];
                }

                // Merge districts
                foreach ($districts as $districtName => $mandals) {
                    $mergedData[$stateName][$districtName] = $mandals;
                }
            }
        }

        foreach ($mergedData as $stateName => $cities) {

            // Create / Get State
            $state = State::firstOrCreate(['name' => $stateName]);

            foreach ($cities as $cityName => $mandals) {

                // Create / Get District
                $city = City::firstOrCreate([
                    'state_id' => $state->id,
                    'name' => $cityName
                ]);

                // Create mandals
                foreach ($mandals as $mandalName) {
                    Mandal::firstOrCreate([
                        'city_id' => $city->id,
                        'name' => $mandalName
                    ]);
                }
            }
        }
    }
}