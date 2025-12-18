<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use App\Models\Salon;

class SalonSeeder extends Seeder
{
    public function run(): void
    {
        $salons = [
            [
                'nom' => 'Elegance Coiffure',
                'adresse' => '12 Avenue de la Liberté, Lomé',
                'telephone' => '+228 90 12 34 56',
                'email' => 'contact@elegance-coiffure.tg',
                'description' => 'Salon moderne spécialisé en tresses africaines et coiffures tendances. Nos coiffeurs experts vous accueillent dans un cadre convivial.',
                'horaire_ouverture' => '08:00',
                'horaire_fermeture' => '19:00',
                'photo' => 'salons/elegance.jpg',
                'actif' => true,
            ],
            [
                'nom' => 'Style & Beauté',
                'adresse' => '45 Rue du Commerce, Lomé',
                'telephone' => '+228 91 23 45 67',
                'email' => 'info@style-beaute.tg',
                'description' => 'Votre salon de référence pour coupes modernes et colorations. Plus de 10 ans d\'expérience à votre service.',
                'horaire_ouverture' => '09:00',
                'horaire_fermeture' => '20:00',
                'photo' => 'salons/style.jpg',
                'actif' => true,
            ],
            [
                'nom' => 'Afro Chic',
                'adresse' => '78 Boulevard du 13 Janvier, Lomé',
                'telephone' => '+228 92 34 56 78',
                'email' => 'hello@afrochic.tg',
                'description' => 'Expert en coiffures afro et tresses complexes. Découvrez nos créations uniques et personnalisées.',
                'horaire_ouverture' => '08:30',
                'horaire_fermeture' => '18:30',
                'photo' => 'salons/afrochic.jpg',
                'actif' => true,
            ],
        ];

        foreach ($salons as $salon) {
            Salon::create($salon);
        }

        $this->command->info('✅ 3 salons créés avec succès !');
    }
}