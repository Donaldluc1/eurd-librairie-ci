<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Group;
use App\Models\Category;
use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Créer les rôles
        $adminRole = Role::create([
            'name' => 'ADMIN',
            'display_name' => 'Administrateur',
            'description' => 'Accès complet à l\'administration'
        ]);

        Role::create([
            'name' => 'USER',
            'display_name' => 'Utilisateur',
            'description' => 'Utilisateur standard'
        ]);

        // Créer les groupes de l'église
        $groups = [
            [
                'name' => 'FJU',
                'full_name' => 'Force Jeune Universelle',
                'description' => 'Jeunes de l\'église',
                'color' => '#3b82f6'
            ],
            [
                'name' => 'TFTEEN',
                'full_name' => 'Adolescents',
                'description' => 'Groupe des adolescents',
                'color' => '#10b981'
            ],
            [
                'name' => 'EVG',
                'full_name' => 'Évangélisation',
                'description' => 'Groupe d\'évangélisation',
                'color' => '#f59e0b'
            ],
            [
                'name' => 'Ouvriers',
                'full_name' => 'Ouvriers du Seigneur',
                'description' => 'Ceux qui servent pendant les cultes',
                'color' => '#ef4444'
            ],
            [
                'name' => 'CALEB',
                'full_name' => 'CALEB',
                'description' => 'Personnes du troisième âge',
                'color' => '#8b5cf6'
            ],
            [
                'name' => 'EBI',
                'full_name' => 'École Biblique Infantile',
                'description' => 'Enfants de l\'église',
                'color' => '#ec4899'
            ]
        ];

        foreach ($groups as $groupData) {
            Group::create($groupData);
        }

        // Créer les catégories
        $categories = [
            [
                'name' => 'Livres Spirituels',
                'slug' => 'livres-spirituels',
                'description' => 'Livres pour l\'enrichissement spirituel',
                'type' => 'livre'
            ],
            [
                'name' => 'Témoignages',
                'slug' => 'témoignages',
                'description' => 'Recueils de témoignages inspirants',
                'type' => 'livre'
            ],
            [
                'name' => 'Uniformes Homme',
                'slug' => 'uniformes-homme',
                'description' => 'Uniformes pour hommes',
                'type' => 'uniforme'
            ],
            [
                'name' => 'Uniformes Femme',
                'slug' => 'uniformes-femme',
                'description' => 'Uniformes pour femmes',
                'type' => 'uniforme'
            ],
            [
                'name' => 'Uniformes Enfant',
                'slug' => 'uniformes-enfant',
                'description' => 'Uniformes pour enfants',
                'type' => 'uniforme'
            ]
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Créer l'utilisateur administrateur
        User::create([
            'name' => 'Administrateur EURD',
            'email' => 'admin@eurd-ci.org',
            'phone' => '+225 0123456789',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'email_verified_at' => now()
        ]);

        // Créer quelques articles de test
        $livreCategory = Category::where('slug', 'livres-spirituels')->first();
        $uniformeCategory = Category::where('slug', 'uniformes-homme')->first();
        $fjuGroup = Group::where('name', 'FJU')->first();

        if ($livreCategory && $fjuGroup && $uniformeCategory) {
            // Livre de test
            Article::create([
                'title' => 'La Foi qui Transforme',
                'slug' => 'la-foi-qui-transforme-' . uniqid(),
                'description' => 'Un livre inspirant sur la puissance transformatrice de la foi en Dieu.',
                'donation_amount' => 5000,
                'stock' => 20,
                'is_available' => true,
                'type' => 'livre',
                'category_id' => $livreCategory->id,
                'author' => 'Évêque Edir Macedo',
                'pages' => 200,
                'isbn' => '978-2-123456-78-9'
            ]);

            // Uniforme de test
            Article::create([
                'title' => 'Tenue des Évangélistes du Groupe d\'Évangélisation',
                'slug' => 'tenue-des-evangelistes-du-groupe-devangelisation-' . uniqid(),
                'description' => 'Uniforme officiel pour les membres du groupe d\'évangélisation.',
                'donation_amount' => 15000,
                'stock' => 10,
                'is_available' => true,
                'type' => 'uniforme',
                'category_id' => $uniformeCategory->id,
                'group_id' => $fjuGroup->id,
                'sizes' => ['S', 'M', 'L', 'XL']
            ]);
        }
    }
}
