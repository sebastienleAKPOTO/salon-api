<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // 1 ADMIN
            [
                'nom' => 'Admin',
                'prenom' => 'Principal',
                'email' => 'admin@salon.com',
                'telephone' => '+228 90 00 00 00',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'photo' => 'users/admin.jpg',
            ],

            // 2 COIFFEURS
            [
                'nom' => 'Mensah',
                'prenom' => 'Ama',
                'email' => 'ama.mensah@salon.com',
                'telephone' => '+228 90 11 11 11',
                'password' => Hash::make('password'),
                'role' => 'coiffeur',
                'photo' => 'users/ama.jpg',
            ],
            [
                'nom' => 'Koffi',
                'prenom' => 'Jean',
                'email' => 'jean.koffi@salon.com',
                'telephone' => '+228 90 22 22 22',
                'password' => Hash::make('password'),
                'role' => 'coiffeur',
                'photo' => 'users/jean.jpg',
            ],

            // 3 CLIENTS
            [
                'nom' => 'Adjoyi',
                'prenom' => 'Marie',
                'email' => 'marie.adjoyi@client.com',
                'telephone' => '+228 91 11 11 11',
                'password' => Hash::make('password'),
                'role' => 'client',
                'photo' => 'users/marie.jpg',
            ],
            [
                'nom' => 'Abalo',
                'prenom' => 'Pierre',
                'email' => 'pierre.abalo@client.com',
                'telephone' => '+228 91 22 22 22',
                'password' => Hash::make('password'),
                'role' => 'client',
                'photo' => 'users/pierre.jpg',
            ],
            [
                'nom' => 'Dzogbede',
                'prenom' => 'Fatima',
                'email' => 'fatima.dzogbede@client.com',
                'telephone' => '+228 91 33 33 33',
                'password' => Hash::make('password'),
                'role' => 'client',
                'photo' => 'users/fatima.jpg',
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        $this->command->info('✅ 6 utilisateurs créés (1 admin, 2 coiffeurs, 3 clients) !');
    }
}
