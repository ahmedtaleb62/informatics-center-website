<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use Illuminate\Support\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::insert([
            [
                'title' => 'Journée de la Programmation Web',
                'description' => 'Une journée dédiée aux langages HTML, CSS, JavaScript, avec ateliers pratiques pour les débutants.',
                'date' => Carbon::now()->addDays(5),
                'location' => 'Centre Informatique – Nouakchott',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Séminaire Excel & Comptabilité',
                'description' => 'Formation gratuite sur l’usage d’Excel dans la comptabilité moderne. Public : étudiants BTS & professionnels.',
                'date' => Carbon::now()->addDays(10),
                'location' => 'Centre Informatique – Nouadhibou',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Atelier PowerPoint & Présentation Pro',
                'description' => 'Apprenez à concevoir des présentations percutantes pour vos projets, formations et soutenances.',
                'date' => Carbon::now()->addDays(15),
                'location' => 'Centre Informatique – Arafat',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Conférence sur l’intelligence artificielle',
                'description' => 'Découvrez les bases de l’IA et son impact dans les domaines de l’éducation et de l’entreprise.',
                'date' => Carbon::now()->addDays(20),
                'location' => 'Centre Informatique – Teyaret',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Bootcamp Fullstack Laravel & Vue.js',
                'description' => 'Formation intensive de 3 jours pour maîtriser le développement web moderne avec Laravel et Vue.',
                'date' => Carbon::now()->addDays(25),
                'location' => 'Centre Informatique – Nouakchott',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
