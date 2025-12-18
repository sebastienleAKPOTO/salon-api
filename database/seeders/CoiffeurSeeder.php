<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use App\Models\Coiffeur;
use App\Models\User;
use App\Models\Salon;

class CoiffeurSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les users coiffeurs
        $amaUser = User::where('email', 'ama.mensah@salon.com')->first();
        $jeanUser = User::where('email', 'jean.koffi@salon.com')->first();

        // Récupérer les salons
        $elegance = Salon::where('nom', 'Elegance Coiffure')->first();
        $styleBeaute = Salon::where('nom', 'Style & Beauté')->first();

        $coiffeurs = [
            [
                'user_id' => $amaUser->id,
                'salon_id' => $elegance->id,
                'specialite' => 'Tresses africaines, Vanilles, Box braids, Crochet braids',
                'annees_experience' => 5,
                'bio' => 'Passionnée par les coiffures afro depuis 5 ans. Spécialiste des tresses complexes et créatives. J\'adore créer des styles uniques pour chaque cliente.',
                'statut' => 'actif',
            ],
            [
                'user_id' => $jeanUser->id,
                'salon_id' => $styleBeaute->id,
                'specialite' => 'Coupes homme, Barbe, Dégradés, Fade',
                'annees_experience' => 8,
                'bio' => 'Expert en coupes modernes et tendances pour hommes. Plus de 8 ans d\'expérience dans les coupes classiques et contemporaines. Perfectionniste dans les finitions.',
                'statut' => 'actif',
            ],
        ];

        foreach ($coiffeurs as $coiffeurData) {
            Coiffeur::create($coiffeurData);
        }

        $this->command->info('✅ 2 coiffeurs créés et associés aux salons !');
    }
}
