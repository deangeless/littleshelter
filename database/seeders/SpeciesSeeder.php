<?php

namespace Database\Seeders;

use App\Models\Species;
use Illuminate\Database\Seeder;

class SpeciesSeeder extends Seeder
{
    public function run(): void
    {
        $species = [
            ['name' => 'Perro', 'slug' => 'perro'],
            ['name' => 'Gato', 'slug' => 'gato'],
            ['name' => 'Conejo', 'slug' => 'conejo'],
            ['name' => 'Ave', 'slug' => 'ave'],
            ['name' => 'Tortuga', 'slug' => 'tortuga'],
        ];

        foreach ($species as $item) {
            Species::create($item);
        }
    }
}