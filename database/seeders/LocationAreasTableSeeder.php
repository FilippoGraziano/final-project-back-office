<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\LocationArea;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class LocationAreasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ho usato questa logica perchè la lista delle location è più corta della lista delle location-area
        $locationList = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/location?limit=50')->json()['results'];

        foreach ($locationList as $key => $value) {

            $response = Http::retry(3, 100)->get($value['url'])->json();

            $location = Location::where('name', $response['name'])->first();
            foreach ($response['areas'] as $area) {

                $newLocationArea = new LocationArea();

                $newLocationArea->name = $area['name'];

                $newLocationArea->location()->associate($location->id);
                $newLocationArea->save();

            }
            
        }
    }
}
