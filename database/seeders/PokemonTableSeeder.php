<?php

namespace Database\Seeders;

use App\Models\Pokemon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class PokemonTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        for ($i = 1; $i < 21; $i++) {

            $response = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/pokemon/' . $i . '/');
            $responseSpecies = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/pokemon-species/' . $i);
            $responseJson = $response->json();
            $responseSpeciesJson = $responseSpecies->json();

            $newPokemon = new Pokemon();

            $newPokemon->name = $responseJson['name'];
            $newPokemon->height = $responseJson['height'] * 10;
            $newPokemon->weight = $responseJson['weight'] / 10;
            $newPokemon->n_international = $responseSpeciesJson['pokedex_numbers'][0]['entry_number'];

            if ($responseSpeciesJson['generation']['name'] == 'generation-i') $newPokemon->generation = 1;
            if ($responseSpeciesJson['generation']['name'] == 'generation-ii') $newPokemon->generation = 2;
            if ($responseSpeciesJson['generation']['name'] == 'generation-iii') $newPokemon->generation = 3;
            if ($responseSpeciesJson['generation']['name'] == 'generation-iv') $newPokemon->generation = 4;
            if ($responseSpeciesJson['generation']['name'] == 'generation-v') $newPokemon->generation = 5;
            if ($responseSpeciesJson['generation']['name'] == 'generation-vi') $newPokemon->generation = 6;
            if ($responseSpeciesJson['generation']['name'] == 'generation-vii') $newPokemon->generation = 7;
            if ($responseSpeciesJson['generation']['name'] == 'generation-viii') $newPokemon->generation = 8;
            if ($responseSpeciesJson['generation']['name'] == 'generation-ix') $newPokemon->generation = 9;

            $englishDescriptions = [];
            foreach ($responseSpecies->json()['flavor_text_entries'] as $arr) {

                if ($arr['language']['name'] == 'en') {
                    $englishDescriptions[] = $arr;
                }
            }
            $newPokemon->description = $englishDescriptions[array_key_last($englishDescriptions)]['flavor_text'];

            if ($responseSpeciesJson['gender_rate'] == -1) {
                $newPokemon->male = 0;
                $newPokemon->female = 0;
            } else {

                $femalePercentual = ($responseSpeciesJson['gender_rate'] / 8) * 100;
                $malePercentual = 100 - $femalePercentual;

                $newPokemon->male = $malePercentual;
                $newPokemon->female = $femalePercentual;

            }


            $newPokemon->image = $responseJson['name'] . '.png';

            $newPokemon->save();

            sleep(1);
        }
    }
}
