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
        
        for ($i = 1; $i < 21; $i++) { 
            
            $response = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/move/' . $i)->json();

            $newMove = new Move();

            $newMove->name = $response['name'];

            $newMove->save();

            sleep(1);
        }

    }
}
