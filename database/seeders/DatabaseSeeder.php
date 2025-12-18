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
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->command->info('🌱 Début du seeding...');
        $this->command->newLine();

        // Ordre important pour respecter les relations
        $this->call([
            SalonSeeder::class,
            UserSeeder::class,
            CoiffeurSeeder::class,
            ServiceSeeder::class,
            DisponibiliteSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('✅ Base de données peuplée avec succès !');
        $this->command->newLine();
        
        // Afficher les credentials
        $this->command->info('📧 Identifiants de connexion :');
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe'],
            [
                ['Admin', 'admin@salon.com', 'password'],
                ['Coiffeur', 'ama.mensah@salon.com', 'password'],
                ['Coiffeur', 'jean.koffi@salon.com', 'password'],
                ['Client', 'marie.adjoyi@client.com', 'password'],
                ['Client', 'pierre.abalo@client.com', 'password'],
                ['Client', 'fatima.dzogbede@client.com', 'password'],
            ]
        );
    }
}
