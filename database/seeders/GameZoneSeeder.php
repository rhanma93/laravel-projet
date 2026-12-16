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
                'content' => "Choisir un jeu, c'est parfois plus long que d'y jouer. Entre les nouveautés, les classiques et les pépites cachées, il y a de quoi se perdre. Voici quelques questions simples à te poser pour trouver l'aventure qui te correspond.\n\nCommence par ton envie du moment. Tu as envie de te détendre après une longue journée, de te creuser la tête sur des énigmes, ou de vivre une grande histoire dont tu seras le héros ? Un jeu calme et contemplatif n'a rien à voir avec un jeu d'action nerveux, et le meilleur jeu du monde peut te décevoir s'il ne correspond pas à ton humeur.\n\nPense ensuite au temps dont tu disposes. Certaines aventures se terminent en quelques heures, d'autres demandent des dizaines d'heures de jeu. Si tes soirées sont courtes, privilégie des jeux faciles à découper en petites sessions. Si tu as du temps devant toi, tu peux te lancer dans un grand monde ouvert.\n\nNe néglige pas les jeux indépendants. Les petits studios osent souvent des idées originales, des univers graphiques surprenants et des histoires que les grosses productions n'oseraient pas raconter. Ils sont aussi souvent moins chers.\n\nPrends le temps de te renseigner : lis des tests, regarde des vidéos de gameplay et vérifie la configuration demandée pour être sûr que ton matériel suive. Beaucoup de jeux proposent une démo ou un essai gratuit, c'est le moyen le plus simple de savoir si l'ambiance te plaît.\n\nEnfin, fais confiance à ton instinct. Une belle direction artistique, une musique qui donne envie ou une première heure qui t'accroche valent mieux que n'importe quelle liste des meilleurs jeux. La prochaine aventure idéale est celle qui te donne envie de lancer la partie ce soir.",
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
