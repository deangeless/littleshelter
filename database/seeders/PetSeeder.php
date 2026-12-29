<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pet;
use App\Models\Species;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // PetSeeder
        $perros = Species::where('slug', 'perros')->first();
        $gatos = Species::where('slug', 'gatos')->first();

        Pet::updateOrCreate(['name' => 'Rocky'], [
            'species_id' => $perros->id,
            'breed' => 'Mestizo',
            'age_months' => 14,
            'description' => 'Juguetón y muy sociable.',
            'is_adopted' => false,
        ]);

        Pet::updateOrCreate(['name' => 'Luna'], [
            'species_id' => $gatos->id,
            'breed' => 'Atigrada',
            'age_months' => 8,
            'description' => 'Tranquila, le gusta dormir al sol.',
            'is_adopted' => false,
        ]);

        Pet::updateOrCreate(['name' => 'Max'], [
            'species_id' => $perros->id,
            'breed' => 'Labrador',
            'age_months' => 36,
            'description' => 'Ya encontró familia.',
            'is_adopted' => true,
        ]);
    }
}
