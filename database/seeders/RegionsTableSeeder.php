<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class RegionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $regionsLists = Http::get('https://pokeapi.co/api/v2/region/')->json()['results'];

        foreach ($regionsLists as $key => $region) {
            
            $newRegion = new Region();

            $newRegion->name = $region['name'];

            $newRegion->save();

        }

    }
}
