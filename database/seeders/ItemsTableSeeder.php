<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $itemList = Http::get('https://pokeapi.co/api/v2/evolution-chain?limit=100')->json()['results'];

        foreach ($itemList as $key => $value) { 
            
            $responseControll = Http::retry(3, 1000)->get('https://pokeapi.co/api/v2/item/' . ($key + 1));
            if ($responseControll->notFound()) break;
            $response = $responseControll->json();

            $newItem = new Item();

            $newItem->name = $response['name'];
            
            foreach ($response['effect_entries'] as $arr) {

                if ($arr['language']['name'] == 'en') $newItem->effect = $arr['effect'];

            }

            $newItem->category = $response['category']['name'];

            $newItem->save();

            sleep(1);
        }

    }
}
