<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nom' => 'Tresses africaines',
                'description' => 'Tresses collées, box braids, vanilles, crochet braids. Styles variés et créatifs pour sublimer vos cheveux. Durée estimée : 3 heures.',
                'prix' => 15000.00,
                'duree' => 180, // 3 heures
                'categorie' => 'Tresses',
                'photo' => 'services/tresses.jpg',
                'populaire' => true,
                'actif' => true,
            ],
            [
                'nom' => 'Coupe homme classique',
                'description' => 'Coupe aux ciseaux ou tondeuse avec finitions soignées. Dégradé, fade ou coupe classique selon vos préférences.',
                'prix' => 3000.00,
                'duree' => 30,
                'categorie' => 'Coupe',
                'photo' => 'services/coupe-homme.jpg',
                'populaire' => true,
                'actif' => true,
            ],
            [
                'nom' => 'Brushing professionnel',
                'description' => 'Brushing professionnel pour cheveux longs ou mi-longs. Résultat lisse et brillant garanti.',
                'prix' => 5000.00,
                'duree' => 45,
                'categorie' => 'Coiffure',
                'photo' => 'services/brushing.jpg',
                'populaire' => false,
                'actif' => true,
            ],
            [
                'nom' => 'Coloration complète',
                'description' => 'Coloration permanente ou semi-permanente. Large choix de couleurs disponibles. Soin protecteur inclus.',
                'prix' => 12000.00,
                'duree' => 120, // 2 heures
                'categorie' => 'Coloration',
                'photo' => 'services/coloration.jpg',
                'populaire' => false,
                'actif' => true,
            ],
            [
                'nom' => 'Défrisage',
                'description' => 'Défrisage chimique avec soin hydratant profond. Produits de qualité professionnelle pour un résultat durable.',
                'prix' => 8000.00,
                'duree' => 90,
                'categorie' => 'Traitement',
                'photo' => 'services/defrisage.jpg',
                'populaire' => false,
                'actif' => true,
            ],
            [
                'nom' => 'Pose de mèches',
                'description' => 'Pose de mèches naturelles ou synthétiques. Différentes longueurs et textures disponibles.',
                'prix' => 10000.00,
                'duree' => 60,
                'categorie' => 'Coiffure',
                'photo' => 'services/meches.jpg',
                'populaire' => true,
                'actif' => true,
            ],
        ];

        foreach ($services as $serviceData) {
            Service::create($serviceData);
        }

        $this->command->info('✅ 6 services créés avec succès !');
    }
}