<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'Application de gestion des élèves',
            'description' => 'Application permettant d\'enregistrer les élèves et de suivre les paiements scolaires.',
        ]);

        Project::create([
            'title' => 'Projet base de données laboratoire',
            'description' => 'Modélisation et gestion d\'une base de données pour un laboratoire médical.',
        ]);

        Project::create([
            'title' => 'Montage Arduino',
            'description' => 'Réalisation d\'un montage simple avec Arduino pour apprendre les bases de l\'électronique.',
        ]);
    }
}