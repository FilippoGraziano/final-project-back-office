<?php

namespace Database\Seeders;

use App\Models\Evolution;
use App\Models\Game;
use App\Models\GameGroup;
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

        $evosList = Http::get('https://pokeapi.co/api/v2/evolution-chain?limit=50')->json()['results'];

        foreach ($evosList as $key => $value) {

            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/evolution-chain/' . ($key + 1));
            if ($responseControll->notFound()) break;
            $response = $responseControll->json();

            $firstEvo = $response['chain']['evolves_to'];
            $pokemon1 = Pokemon::where('name', $response['chain']['species']['name'])->first();
            foreach ($firstEvo as $firstArr) {

                $evoPokemon1 = Pokemon::where('name', $firstArr['species']['name'])->first();
                $secondEvo = $firstArr['evolves_to'];
                if (count($secondEvo) != 0) {

                    foreach ($secondEvo as $secondArr) {

                        $evoPokemon2 = Pokemon::where('name', $secondArr['species']['name'])->first();
                        $thirdEvo = $secondArr['evolves_to'];
                        if (count($thirdEvo) != 0) {

                            foreach ($thirdEvo as $thirdArr) {

                                $evoPokemon3 = Pokemon::where('name', $thirdArr['species']['name'])->first();

                                $newEvolution3 = new Evolution();
                                $newEvolution3->pokemon_id = $evoPokemon2->id;
                                $newEvolution3->evo_pokemon_id = $evoPokemon3->id;
                                $newEvolution3->save();

                                $evoDetails3 = $thirdArr['evolution_details'];
                                foreach ($evoDetails3 as $arr2) {

                                    $evoDetailsValue = [];
                                    foreach ($arr2 as $key2 => $value2) {

                                        if ($key2 == 'version_group') {

                                            $game = GameGroup::where('name', $value2['name'])->first();

                                            $evoDetailsValue['game_id'] = $game->id;
                                            continue;
                                        }

                                        if (!is_null($value2) && ($key2 == 'item' || $key2 == 'held_item')) {

                                            $item = Item::where('name', $value2['name'])->first();

                                            $evoDetailsValue[$key2] = $item->id;
                                            continue;
                                        }

                                        if (is_array($value2) && array_key_first($value2) == 'name') {

                                            $evoDetailsValue[$key2] = $value2['name'];
                                            continue;
                                        }

                                        if (is_array($value2) && $key2 == 'allowed_natures') {

                                            $natures = '';
                                            foreach ($value2 as $key3 => $value3) {

                                                $lastKey = array_key_last($value2);

                                                if ($key3 == $lastKey) {
                                                    $natures .= $value3['name'];
                                                }

                                                $natures .= $value3['name'] . ', ';
                                            }

                                            $evoDetailsValue[$key2] = $natures;
                                            continue;
                                        }

                                        if (!is_null($value2) && $key2 == 'condition_expression') {
                                            $evoDetailsValue['evolution_chance'] = $value2['percentage_chance'];
                                            continue;
                                        }

                                        if (!is_null($value2) || $value2) {

                                            $evoDetailsValue[$key2] = $value2;

                                            continue;
                                        }

                                        continue;
                                    }
                                    $newEvolution3->evoDetails()->create($evoDetailsValue);
                                }
                            }
                        }

                        $newEvolution2 = new Evolution();
                        $newEvolution2->pokemon_id = $evoPokemon1->id;
                        $newEvolution2->evo_pokemon_id = $evoPokemon2->id;
                        $newEvolution2->save();

                        $evoDetails2 = $secondArr['evolution_details'];
                        foreach ($evoDetails2 as $arr2) {

                            $evoDetailsValue = [];
                            foreach ($arr2 as $key2 => $value2) {

                                if ($key2 == 'version_group') {

                                    $game = GameGroup::where('name', $value2['name'])->first();

                                    $evoDetailsValue['game_id'] = $game->id;
                                    continue;
                                }

                                if (!is_null($value2) && ($key2 == 'item' || $key2 == 'held_item')) {

                                    $item = Item::where('name', $value2['name'])->first();

                                    $evoDetailsValue[$key2] = $item->id;
                                    continue;
                                }

                                if (is_array($value2) && array_key_first($value2) == 'name') {

                                    $evoDetailsValue[$key2] = $value2['name'];
                                    continue;
                                }

                                if (is_array($value2) && $key2 == 'allowed_natures') {

                                    $natures = '';
                                    foreach ($value2 as $key3 => $value3) {

                                        $lastKey = array_key_last($value2);

                                        if ($key3 == $lastKey) {
                                            $natures .= $value3['name'];
                                        }

                                        $natures .= $value3['name'] . ', ';
                                    }

                                    $evoDetailsValue[$key2] = $natures;
                                    continue;
                                }

                                if (!is_null($value2) && $key2 == 'condition_expression') {
                                    $evoDetailsValue['evolution_chance'] = $value2['percentage_chance'];
                                    continue;
                                }

                                if (!is_null($value2) || $value2) {

                                    $evoDetailsValue[$key2] = $value2;

                                    continue;
                                }

                                continue;
                            }
                            $newEvolution2->evoDetails()->create($evoDetailsValue);
                        }
                    }
                }

                $newEvolution = new Evolution();
                $newEvolution->pokemon_id = $pokemon1->id;
                $newEvolution->evo_pokemon_id = $evoPokemon1->id;
                $newEvolution->save();

                $evoDetails = $firstArr['evolution_details'];
                foreach ($evoDetails as $arr2) {

                    $evoDetailsValue = [];
                    foreach ($arr2 as $key2 => $value2) {

                        if ($key2 == 'version_group') {

                            $game = GameGroup::where('name', $value2['name'])->first();

                            $evoDetailsValue['game_id'] = $game->id;
                            continue;
                        }

                        if (!is_null($value2) && ($key2 == 'item' || $key2 == 'held_item')) {

                            $item = Item::where('name', $value2['name'])->first();

                            $evoDetailsValue[$key2] = $item->id;
                            continue;
                        }

                        if (is_array($value2) && array_key_first($value2) == 'name') {

                            $evoDetailsValue[$key2] = $value2['name'];
                            continue;
                        }

                        if (is_array($value2) && $key2 == 'allowed_natures') {

                            $natures = '';
                            foreach ($value2 as $key3 => $value3) {

                                $lastKey = array_key_last($value2);

                                if ($key3 == $lastKey) {
                                    $natures .= $value3['name'];
                                }

                                $natures .= $value3['name'] . ', ';
                            }

                            $evoDetailsValue[$key2] = $natures;
                            continue;
                        }

                        if (!is_null($value2) && $key2 == 'condition_expression') {
                            $evoDetailsValue['evolution_chance'] = $value2['percentage_chance'];
                            continue;
                        }

                        if (!is_null($value2) || $value2) {

                            $evoDetailsValue[$key2] = $value2;

                            continue;
                        }

                        continue;
                    }
                    $newEvolution->evoDetails()->create($evoDetailsValue);
                }
            }

            sleep(1);
        }
    }
}
