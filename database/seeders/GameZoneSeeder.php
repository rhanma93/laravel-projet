<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameZoneSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'actualites'],
            ['name' => 'Actualités']
        );

        $samples = [
            [
                'title' => 'Les sorties gaming à surveiller cette semaine',
                'excerpt' => 'Un aperçu des jeux qui pourraient retenir l’attention des joueurs.',
                'content' => "Bienvenue sur GameZone !\n\nPour la semaine du 14 au 20 décembre 2026 (post-Game Awards, donc assez calme en gros lancements inédits), la sortie phare en France est Silver Palace, un action-RPG en monde ouvert free-to-play disponible sur PC, PS5, iOS et Android",
                'image_url' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1200',
            ],
            [
                'title' => 'Comment choisir sa prochaine aventure vidéoludique',
                'excerpt' => 'Quelques pistes pour trouver un jeu adapté à tes envies.',
                'content' => "Voici un deuxième article de démonstration !\n\nLorem ipsum",
                'image_url' => 'https://static.fnac-static.com/multimedia/Images/FD/Comete/135576/CCP_IMG_1200x800/1778074.jpg',
            ],
                        [
                'title' => 'Le jeu indépendant à découvrir',
                'excerpt' => 'Les créations indépendantes réservent souvent de belles surprises.',
                'content' => "Chants of Sennaar est un jeu vidéo d'aventure et de réflexion français sorti le 5 septembre 2023, développé par le studio toulousain Rundisc (Julien Moya et Thomas Panuel) et édité par Focus Entertainment. Inspiré du mythe de la tour de Babel, il met en scène un personnage muet qui doit déchiffrer des langues fictives pour rétablir le lien entre les peuples d'une immense tour.",
                'image_url' => '/images/chants-of-sennaar.webp',
            ],
        ];

        foreach ($samples as $sample) {
            Article::updateOrCreate(
                ['slug' => Str::slug($sample['title'])],
                [
                    ...$sample,
                    'category_id' => $category->id,
                    'published_at' => now()->subHours(rand(1, 72)),
                    'is_published' => true,
                ]
            );
        }
    }
}
