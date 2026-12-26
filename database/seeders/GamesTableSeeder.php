<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class GamesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gamesList = Http::get('https://pokeapi.co/api/v2/version-group?limit=32')->json()['results'];

        foreach ($gamesList as $key => $value) {

            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/version-group/' . ($key + 1));
            if ($responseControll->notFound()) break;
            $response = $responseControll->json();

            if (count($response['regions']) == 0) continue;

            $newGame = new Game();

            $newGame->name = $response['name'];

            if ($response['generation']['name'] == 'generation-i') $newGame->generation = 1;
            if ($response['generation']['name'] == 'generation-ii') $newGame->generation = 2;
            if ($response['generation']['name'] == 'generation-iii') $newGame->generation = 3;
            if ($response['generation']['name'] == 'generation-iv') $newGame->generation = 4;
            if ($response['generation']['name'] == 'generation-v') $newGame->generation = 5;
            if ($response['generation']['name'] == 'generation-vi') $newGame->generation = 6;
            if ($response['generation']['name'] == 'generation-vii') $newGame->generation = 7;
            if ($response['generation']['name'] == 'generation-viii') $newGame->generation = 8;
            if ($response['generation']['name'] == 'generation-ix') $newGame->generation = 9;

            $newGame->region = $response['regions'][0]['name'];
            $newGame->region_2 = null;
            if (count($response['regions']) == 2) {
                $newGame->region = $response['regions'][1]['name'];
                $newGame->region_2 = $response['regions'][0]['name'];
            }

            $newGame->save();

            sleep(1);
        }
    }
}
