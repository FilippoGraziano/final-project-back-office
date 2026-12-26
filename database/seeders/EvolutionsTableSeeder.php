<?php

namespace Database\Seeders;

use App\Models\Evolution;
use App\Models\Item;
use App\Models\Pokemon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class EvolutionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $evosList = Http::get('https://pokeapi.co/api/v2/evolution-chain/')->json()['results'];

        foreach ($evosList as $key => $value) {

            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/evolution-chain/' . ($key + 1));
            if ($responseControll->notFound()) break;
            $response = $responseControll->json();

            $firstEvo = $response['chain']['evolves_to'];
            $pokemon1 = Pokemon::where('name', $response['chain']['species']['name'])->first();
            $evoPokemon1 = Pokemon::where('name', $firstEvo['species']['name'])->first();
            foreach ($firstEvo as $key2 => $arr) {

                $evoDetails = $arr['evolution_details'][0];
                if ($evoDetails['trigger']['name'] == 'use-item') {

                    $item = Item::where('name', $evoDetails['item']['name'])->first();

                    $evolution1 = Evolution::create([
                        'pokemon_id' => $pokemon1->id,
                        'evo_method' => $response['chain']['evolves_to'],
                        'item_id' => $item->id,
                        'evo_pokemon_id' => $evoPokemon1->id,

                    ]);
                } else if ($evoDetails['trigger']['name'] == 'trade' && !is_null($evoDetails['held_item'])) {

                    $heldItem = Item::where('name', $evoDetails['held_item']['name'])->first();

                    $evolution1 = Evolution::create([
                        'pokemon_id' => $pokemon1->id,
                        'evo_method' => $response['chain']['evolves_to'],
                        'item_id' => 0,
                        'evo_pokemon_id' => $evoPokemon1->id,
                    ]);
                } else {

                    $evolution1 = Evolution::create([
                        'pokemon_id' => $pokemon1->id,
                        'evo_method' => $response['chain']['evolves_to'],
                        'item_id' => null,
                        'evo_pokemon_id' => $evoPokemon1->id,
                    ]);
                }
            }


            sleep(1);
        }
    }
}
