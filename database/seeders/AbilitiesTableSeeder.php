<?php

namespace Database\Seeders;

use App\Models\Ability;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class AbilitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $abilitiesList = Http::get('https://pokeapi.co/api/v2/ability?limit=100')->json()['results'];

        foreach ($abilitiesList as $key => $value) {

            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/ability/' . ($key + 1));
            if ($responseControll->notFound()) break;
            $response = $responseControll->json();

            $newAbility = new Ability();

            $newAbility->name = $response['name'];

            foreach ($response['effect_entries'] as $arr) {

                if ($arr['language']['name'] == 'en') {

                    $newAbility->effect = $arr['effect'];

                }

            }

            $newAbility->save();

            sleep(1);
        }

    }
}
