<?php

namespace Database\Seeders;

use App\Models\Ability;
use App\Models\Game;
use App\Models\Move;
use App\Models\Pokemon;
use App\Models\Stat;
use App\Models\Type;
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

        $pokemonList = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/pokemon?limit=50')->json()['results'];

        foreach ($pokemonList as $key => $value) {

            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/pokemon/' . ($key + 1));
            $responseSpeciesControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/pokemon-species/' . ($key + 1));
            if ($responseControll->notFound() || $responseSpeciesControll->notFound()) break;
            $response = $responseControll->json();
            $responseSpecies = $responseSpeciesControll->json();

            $newPokemon = new Pokemon();

            $newPokemon->name = $response['name'];
            $newPokemon->height = $response['height'] * 10;
            $newPokemon->weight = $response['weight'] / 10;
            $newPokemon->n_international = $responseSpecies['pokedex_numbers'][0]['entry_number'];

            if ($responseSpecies['generation']['name'] == 'generation-i') $newPokemon->generation = 1;
            if ($responseSpecies['generation']['name'] == 'generation-ii') $newPokemon->generation = 2;
            if ($responseSpecies['generation']['name'] == 'generation-iii') $newPokemon->generation = 3;
            if ($responseSpecies['generation']['name'] == 'generation-iv') $newPokemon->generation = 4;
            if ($responseSpecies['generation']['name'] == 'generation-v') $newPokemon->generation = 5;
            if ($responseSpecies['generation']['name'] == 'generation-vi') $newPokemon->generation = 6;
            if ($responseSpecies['generation']['name'] == 'generation-vii') $newPokemon->generation = 7;
            if ($responseSpecies['generation']['name'] == 'generation-viii') $newPokemon->generation = 8;
            if ($responseSpecies['generation']['name'] == 'generation-ix') $newPokemon->generation = 9;

            $englishDescriptions = [];
            foreach ($responseSpecies['flavor_text_entries'] as $arr) {

                if ($arr['language']['name'] == 'en') {
                    $englishDescriptions[] = $arr;
                }
            }
            $newPokemon->description = $englishDescriptions[array_key_last($englishDescriptions)]['flavor_text'];

            if ($responseSpecies['gender_rate'] == -1) {
                $newPokemon->male = 0;
                $newPokemon->female = 0;
            } else {

                $femalePercentual = ($responseSpecies['gender_rate'] / 8) * 100;
                $malePercentual = 100 - $femalePercentual;

                $newPokemon->male = $malePercentual;
                $newPokemon->female = $femalePercentual;
            }


            $newPokemon->image = $response['name'] . '.png';

            $newPokemon->save();

            // add pokemon types
            // foreach ($response['types'] as $arr) {
            //     $type = Type::where('name', $arr['type']['name'])->first();

            //     $newPokemon->types()->attach($type->id);
            // }

            // add pokemon abilities
            // foreach ($response['abilities'] as $arr) {
            //     $ability = Ability::where('name', $arr['ability']['name'])->first();

            //     if ($arr['slot'] == 1) {
            //         $newPokemon->abilities()->attach($ability->id, [
            //             'primary_ability' => true,
            //             'secondary_ability' => false,
            //             'special_ability' => false,
            //         ]);
            //     }

            //     if ($arr['slot'] == 2) {
            //         $newPokemon->abilities()->attach($ability->id, [
            //             'primary_ability' => false,
            //             'secondary_ability' => true,
            //             'special_ability' => false,
            //         ]);
            //     }

            //     if ($arr['is_hidden']) {
            //         $newPokemon->abilities()->attach($ability->id, [
            //             'primary_ability' => false,
            //             'secondary_ability' => false,
            //             'special_ability' => true,
            //         ]);
            //     }

            // }

            // add pokemon moves
            // foreach ($response['moves'] as $key => $arr) {

            //     $move = Move::where('name', $arr['move']['name'])->first();

            //     foreach ($arr['version_group_details'] as $key2 => $arr2) {

            //         $game = Game::where('name', $arr2['version_group']['name'])->first();
            //         if (is_null($game)) continue;

            //         if ($arr2['move_learn_method']['name'] == 'level-up') {

            //             $newPokemon->moves()->attach($move->id, [
            //             'game_id' => $game->id,
            //             'learning_level' => $arr2['level_learned_at'],
            //             'learning_method' => $arr2['move_learn_method']['name']
            //             ]);

            //             continue;
            //         }

            //         $newPokemon->moves()->attach($move->id, [
            //             'game_id' => $game->id,
            //             'learning_method' => $arr2['move_learn_method']['name']
            //         ]);

            //         continue;
            //     }
            // }

            // add pokemon stats
            // $totStats = 0;
            // $stats = [];
            // foreach ($response['stats'] as $stat) {

            //     $totStats += $stat['base_stat'];
            //     $stats[$stat['stat']['name']] = $stat['base_stat'];

            // }
            // $newPokemon->stats()->create([
            //     'tot_stats' => $totStats,
            //     'hp' => $stats['hp'],
            //     'attack' => $stats['attack'],
            //     'defense' => $stats['defense'],
            //     'sp_attack' => $stats['special-attack'],
            //     'sp_defense' => $stats['special-defense'],
            //     'speed' => $stats['speed'],
            // ]);

            sleep(1);
        }
    }
}
