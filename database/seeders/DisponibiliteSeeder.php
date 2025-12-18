<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use App\Models\Disponibilite;
use App\Models\Coiffeur;

class DisponibiliteSeeder extends Seeder
{
    public function run(): void
    {
        $coiffeurs = Coiffeur::all();

        // Jours de travail (Lundi à Samedi)
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];

        foreach ($coiffeurs as $coiffeur) {
            foreach ($jours as $jour) {
                Disponibilite::create([
                    'coiffeur_id' => $coiffeur->id,
                    'jour_semaine' => $jour,
                    'heure_debut' => '09:00',
                    'heure_fin' => '18:00',
                ]);
            }
        }

        $this->command->info('✅ Disponibilités créées pour tous les coiffeurs (Lun-Sam 9h-18h) !');
    }
}