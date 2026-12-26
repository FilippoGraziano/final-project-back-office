<?php

namespace Database\Seeders;

use App\Models\Move;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class MovesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $movesList = Http::get('https://pokeapi.co/api/v2/move?limit=100')->json()['results']; 
        
        foreach ($movesList as $key => $value) { 
            
            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/move/' . ($key + 1));
            if ($responseControll->notFound()) break;
            $response = $responseControll->json();

            $newMove = new Move();

            $newMove->name = $response['name'];

            $newMove->save();

            sleep(1);
        }

    }
}
