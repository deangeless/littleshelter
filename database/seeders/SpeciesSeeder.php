<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Species;

class SpeciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // SpeciesSeeder
        foreach ([
            ['name' => 'Perros', 'slug' => 'perros'],
            ['name' => 'Gatos', 'slug' => 'gatos'],
            ['name' => 'Conejos', 'slug' => 'conejos'],
        ] as $species) {
            Species::updateOrCreate(['slug' => $species['slug']], $species);
        }
    }
}
