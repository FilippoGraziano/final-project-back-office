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

        foreach ($regionsLists as $key => $value) {
            
            $response = Http::retry(3, 1000)->get($value['url'])->json();

            $newRegion = new Region();

            $newRegion->name = $response['name'];
            
            $newRegion->save();

            foreach ($response['locations'] as $key2 => $location) {

                $newRegion->locations()->create([
                    'name' => $location['name']
                ]);

            }

            sleep(1);
        }

    }
}
