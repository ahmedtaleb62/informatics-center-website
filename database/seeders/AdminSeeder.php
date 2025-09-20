<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['phone' => '42740370'], // identifiant unique (par exemple : téléphone)
            [
                'name' => 'Ahmed',
                'profile' => 'admin.png',
                'code' => Hash::make('admin1234'), // mot de passe par défaut
                'role' => 'admin',
                'matiere' => null,
            ]
        );
    }
}

