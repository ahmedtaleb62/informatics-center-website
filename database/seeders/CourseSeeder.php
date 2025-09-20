<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\User;
use App\Models\Category;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $prof = \App\Models\User::where('role', 'professeur')->first();

        if (!$prof) return;

        // Catégories
        $informatique = Category::where('name', 'Informatique')->first();
        $comptabilite = Category::where('name', 'Comptabilité')->first();
        $langues = Category::where('name', 'Langues')->first();
        $programmation = Category::where('name', 'Programmation')->first();

        $courses = [
            [
                'title' => 'Initiation à Laravel',
                'description' => 'Cours complet sur Laravel 10',
                'price' => 49.99,
                'hours' => 20,
                'category' => $programmation,
            ],
            [
                'title' => 'Maîtriser Word et Excel',
                'description' => 'Utilisation professionnelle des outils Word & Excel',
                'price' => 29.99,
                'hours' => 15,
                'category' => $informatique,
            ],
            [
                'title' => 'Langue française - Niveau débutant',
                'description' => 'Améliorer son expression et sa grammaire française',
                'price' => 39.99,
                'hours' => 25,
                'category' => $langues,
            ],
            [
                'title' => 'Langue anglaise - Communication de base',
                'description' => 'Apprendre à parler et comprendre l’anglais du quotidien',
                'price' => 39.99,
                'hours' => 25,
                'category' => $langues,
            ],
            [
                'title' => 'Comptabilité Générale - Niveau 1',
                'description' => 'Introduction aux bases de la comptabilité en entreprise',
                'price' => 59.99,
                'hours' => 30,
                'category' => $comptabilite,
            ],
        ];

        foreach ($courses as $data) {
            if ($data['category']) {
                Course::create([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'hours' => $data['hours'],
                    'image' => null,
                    'category_id' => $data['category']->id,
                    'user_id' => $prof->id,
                    'date_debut' => now()->addDays(rand(1, 10)),
                    'date_fin' => now()->addDays(rand(15, 30)),
                    'status' => 'en_attente',
                ]);
            }
        }
    }
}
