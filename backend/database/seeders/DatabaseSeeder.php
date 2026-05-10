<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Utilisateur de test
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name'     => 'Utilisateur Test',
                'password' => Hash::make('password'),
            ]
        );

        // Notes d'exemple
        $notes = [
            [
                'title'    => 'Réunion équipe demain',
                'content'  => 'Préparer le bilan du sprint, slides de présentation et liste des blocages à discuter.',
                'priority' => 'Haute',
            ],
            [
                'title'    => 'Idées de projet React',
                'content'  => 'Créer une app de gestion de tâches avec drag & drop, thème sombre, et notifications push.',
                'priority' => 'Moyenne',
            ],
            [
                'title'    => 'Courses à faire',
                'content'  => 'Lait, pain, œufs, fruits, café et yaourts.',
                'priority' => 'Basse',
            ],
            [
                'title'    => 'Lire documentation Laravel 12',
                'content'  => 'Voir les nouveautés : Livewire v3, Folio, Volt et les améliorations de Sanctum.',
                'priority' => 'Haute',
            ],
            [
                'title'    => 'Pratiquer l\'algorithme',
                'content'  => null,
                'priority' => 'Moyenne',
            ],
            [
                'title'    => 'Mettre à jour le CV',
                'content'  => 'Ajouter les projets récents, les nouvelles compétences et le lien GitHub.',
                'priority' => 'Haute',
            ],
        ];

        foreach ($notes as $noteData) {
            Note::create(array_merge($noteData, ['user_id' => $user->id]));
        }
    }
}
