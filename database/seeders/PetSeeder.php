<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\Species;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        $pets = [
            // Perros
            [
                'species' => 'perro',
                'name' => 'Max',
                'breed' => 'Labrador',
                'age_months' => 24,
                'description' => 'Muy juguetón y amigable. Le encanta correr.',
                'is_adopted' => false,
            ],
            [
                'species' => 'perro',
                'name' => 'Luna',
                'breed' => 'Husky Siberiano',
                'age_months' => 18,
                'description' => 'Cariñosa y llena de energía.',
                'is_adopted' => false,
            ],
            [
                'species' => 'perro',
                'name' => 'Rocky',
                'breed' => 'Mestizo',
                'age_months' => 48,
                'description' => 'Tranquilo y muy leal.',
                'is_adopted' => true,
            ],
            [
                'species' => 'perro',
                'name' => 'Toby',
                'breed' => 'Beagle',
                'age_months' => 8,
                'description' => 'Un cachorro curioso y juguetón.',
                'is_adopted' => false,
            ],

            // Gatos
            [
                'species' => 'gato',
                'name' => 'Michi',
                'breed' => 'Siamés',
                'age_months' => 12,
                'description' => 'Le gusta dormir cerca de las personas.',
                'is_adopted' => false,
            ],
            [
                'species' => 'gato',
                'name' => 'Nala',
                'breed' => 'Persa',
                'age_months' => 30,
                'description' => 'Una gata tranquila y elegante.',
                'is_adopted' => true,
            ],
            [
                'species' => 'gato',
                'name' => 'Simba',
                'breed' => 'Mestizo',
                'age_months' => 5,
                'description' => 'Pequeño, inquieto y muy juguetón.',
                'is_adopted' => false,
            ],
            [
                'species' => 'gato',
                'name' => 'Oliver',
                'breed' => 'Maine Coon',
                'age_months' => 20,
                'description' => 'Un gato sociable y curioso.',
                'is_adopted' => false,
            ],

            // Conejos
            [
                'species' => 'conejo',
                'name' => 'Copito',
                'breed' => 'Cabeza de León',
                'age_months' => 6,
                'description' => 'Le encanta comer zanahorias y explorar.',
                'is_adopted' => false,
            ],
            [
                'species' => 'conejo',
                'name' => 'Tambor',
                'breed' => 'Rex',
                'age_months' => 14,
                'description' => 'Muy tranquilo y acostumbrado a las personas.',
                'is_adopted' => true,
            ],
            [
                'species' => 'conejo',
                'name' => 'Nube',
                'breed' => 'Holandés',
                'age_months' => 9,
                'description' => 'Pequeño y bastante curioso.',
                'is_adopted' => false,
            ],
            [
                'species' => 'conejo',
                'name' => 'Moka',
                'breed' => null,
                'age_months' => 4,
                'description' => 'Una conejita tímida que necesita paciencia.',
                'is_adopted' => false,
            ],

            // Aves
            [
                'species' => 'ave',
                'name' => 'Paco',
                'breed' => 'Periquito',
                'age_months' => 10,
                'description' => 'Le gusta cantar durante las mañanas.',
                'is_adopted' => false,
            ],
            [
                'species' => 'ave',
                'name' => 'Kiwi',
                'breed' => 'Canario',
                'age_months' => 16,
                'description' => 'Tiene un canto muy bonito.',
                'is_adopted' => false,
            ],
            [
                'species' => 'ave',
                'name' => 'Rio',
                'breed' => 'Agapornis',
                'age_months' => 8,
                'description' => 'Muy activo y sociable.',
                'is_adopted' => true,
            ],
            [
                'species' => 'ave',
                'name' => 'Sol',
                'breed' => 'Periquito',
                'age_months' => 20,
                'description' => 'Disfruta mucho de la compañía.',
                'is_adopted' => false,
            ],

            // Tortugas
            [
                'species' => 'tortuga',
                'name' => 'Manuelita',
                'breed' => 'Tortuga de orejas rojas',
                'age_months' => 36,
                'description' => 'Una tortuga tranquila que necesita un espacio adecuado.',
                'is_adopted' => false,
            ],
            [
                'species' => 'tortuga',
                'name' => 'Donatello',
                'breed' => 'Tortuga de caja',
                'age_months' => 60,
                'description' => 'Le gusta explorar lentamente su entorno.',
                'is_adopted' => true,
            ],
            [
                'species' => 'tortuga',
                'name' => 'Shelly',
                'breed' => null,
                'age_months' => 18,
                'description' => 'Una pequeña tortuga muy curiosa.',
                'is_adopted' => false,
            ],
            [
                'species' => 'tortuga',
                'name' => 'Leonardo',
                'breed' => 'Tortuga de orejas rojas',
                'age_months' => 42,
                'description' => 'Necesita un hogar con espacio acuático adecuado.',
                'is_adopted' => false,
            ],
        ];

        foreach ($pets as $item) {
            $species = Species::where('slug', $item['species'])->firstOrFail();

            Pet::create([
                'species_id' => $species->id,
                'name' => $item['name'],
                'breed' => $item['breed'],
                'age_months' => $item['age_months'],
                'description' => $item['description'],
                'is_adopted' => $item['is_adopted'],
            ]);
        }
    }
}