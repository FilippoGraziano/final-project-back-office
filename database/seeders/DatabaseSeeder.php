<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $this->call([
            // TypesTableSeeder::class,
            // AbilitiesTableSeeder::class,
            RegionsTableSeeder::class,
            LocationAreasTableSeeder::class,
            // GamesTableSeeder::class,
            // GamesGroupsTableSeeder::class,
            // MovesTableSeeder::class,
            // ItemsTableSeeder::class,
            // PokemonTableSeeder::class,
            // EvolutionsTableSeeder::class,
        ]);

    }
}
