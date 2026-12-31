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
        
        $gamesList = Http::retry(3, 100)->get('https://pokeapi.co/api/v2/version/')->json()['results'];

        foreach ($gamesList as $key => $value) {
            
            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/version/' . ($key + 1));
            if ($responseControll->notFound()) break;
            $response = $responseControll->json();

            $newGame = new Game();

            $newGame->name = $response['name'];

            $newGame->save();

        }

    }
}
