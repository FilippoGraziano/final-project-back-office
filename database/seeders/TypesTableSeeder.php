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
            'Normal' => [ 'color' => '#A8A77A' ],
            'Fire' => [ 'color' => '#EE8130' ],
            'Water' => [ 'color' => '#6390F0' ],
            'Grass' => [ 'color' => '#7AC74C' ],
            'Electric' => [ 'color' => '#F7D02C' ],
            'Ice' => [ 'color' => '#96D9D6' ],
            'Fighting' => [ 'color' => '#C22E28' ],
            'Poison' => [ 'color' => '#A33EA1' ],
            'Ground' => [ 'color' => '#E2BF65' ],
            'Flying' => [ 'color' => '#A98FF3' ],
            'Psychic' => [ 'color' => '#F95587' ],
            'Bug' => [ 'color' => '#A6B91A' ],
            'Rock' => [ 'color' => '#B6A136' ],
            'Ghost' => [ 'color' => '#735797' ],
            'Dragon' => [ 'color' => '#6F35FC' ],
            'Dark' => [ 'color' => '#705746' ],
            'Steel' => [ 'color' => '#B7B7CE' ],
            'Fairy' => [ 'color' => '#D685AD' ],
        ];

        foreach ($types as $key => $type) {

            $newtype = new Type();

            $newtype->name = $key;
            $newtype->color = $type['color'];

            $newtype->save();

        }

    }
}
