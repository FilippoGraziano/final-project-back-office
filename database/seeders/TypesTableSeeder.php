<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'normal' => [ 'color' => '#A8A77A' ],
            'fire' => [ 'color' => '#EE8130' ],
            'water' => [ 'color' => '#6390F0' ],
            'grass' => [ 'color' => '#7AC74C' ],
            'electric' => [ 'color' => '#F7D02C' ],
            'ice' => [ 'color' => '#96D9D6' ],
            'fighting' => [ 'color' => '#C22E28' ],
            'poison' => [ 'color' => '#A33EA1' ],
            'ground' => [ 'color' => '#E2BF65' ],
            'flying' => [ 'color' => '#A98FF3' ],
            'psychic' => [ 'color' => '#F95587' ],
            'bug' => [ 'color' => '#A6B91A' ],
            'rock' => [ 'color' => '#B6A136' ],
            'ghost' => [ 'color' => '#735797' ],
            'dragon' => [ 'color' => '#6F35FC' ],
            'dark' => [ 'color' => '#705746' ],
            'steel' => [ 'color' => '#B7B7CE' ],
            'fairy' => [ 'color' => '#D685AD' ],
        ];

        foreach ($types as $key => $type) {

            $newtype = new Type();

            $newtype->name = $key;
            $newtype->color = $type['color'];

            $newtype->save();

        }

    }
}
