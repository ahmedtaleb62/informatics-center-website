<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Informatique', 'description' => 'Cours sur les outils et logiciels informatiques'],
            ['name' => 'Langues', 'description' => 'Anglais, Français et autres langues'],
            ['name' => 'Comptabilité', 'description' => 'Bases et logiciels de comptabilité'],
            ['name' => 'Programmation', 'description' => 'Cours de code (PHP, Java, Python...)'],
        ]);
    }
}

