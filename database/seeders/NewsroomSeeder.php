<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class NewsroomSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Ciudad', 'slug' => 'ciudad'],
            ['name' => 'Seguridad', 'slug' => 'seguridad'],
            ['name' => 'Cultura', 'slug' => 'cultura'],
            ['name' => 'Gastronomía', 'slug' => 'gastronomia'],
            ['name' => 'Deportes', 'slug' => 'deportes'],
        ])->mapWithKeys(fn (array $category) => [
            $category['slug'] => Category::firstOrCreate(['slug' => $category['slug']], $category),
        ]);

        foreach ([
            ['name' => 'En portada', 'slug' => 'en-portada', 'position' => 1],
            ['name' => 'Ciudad', 'slug' => 'portada-ciudad', 'position' => 2],
            ['name' => 'Cultura y sabores', 'slug' => 'cultura-y-sabores', 'position' => 3],
        ] as $section) {
            HomepageSection::firstOrCreate(['slug' => $section['slug']], $section);
        }

        $articles = [
            [
                'title' => 'La ciudad que se encuentra en cada esquina',
                'slug' => 'la-ciudad-que-se-encuentra-en-cada-esquina',
                'excerpt' => 'Historias, ideas y personas que están cambiando la forma de vivir nuestros barrios.',
                'category' => 'ciudad',
                'image' => 'photo-1519501025264-65ba15a82390',
                'alt' => 'Vista urbana de una ciudad al atardecer',
                'featured' => true,
                'hours_ago' => 3,
                'body' => '<p>La ciudad se descubre mejor caminando. En sus calles conviven nuevas ideas, comercios de toda la vida y comunidades que construyen un futuro en común.</p><h2>Un lugar para volver a encontrarnos</h2><p>Conversamos con quienes trabajan cada día para hacer de su barrio un espacio más amable, activo y lleno de posibilidades.</p>',
            ],
            [
                'title' => 'Una mesa larga para celebrar los sabores locales',
                'slug' => 'una-mesa-larga-para-celebrar-los-sabores-locales',
                'excerpt' => 'Cocineras y cocineros comparten los ingredientes que dan identidad a la cocina de aquí.',
                'category' => 'gastronomia',
                'image' => 'photo-1504674900247-0877df9cc836',
                'alt' => 'Platos frescos servidos alrededor de una mesa',
                'featured' => false,
                'hours_ago' => 8,
                'body' => '<p>La cocina local tiene algo de conversación: cada ingrediente trae consigo una historia y cada receta reúne a quienes la preparan con cariño.</p><h2>Sabores que cuentan historias</h2><p>Visitamos proyectos independientes que apuestan por el producto de temporada y por mantener viva la tradición de compartir la mesa.</p>',
            ],
            [
                'title' => 'El pequeño escenario que está dando voz a nuevas bandas',
                'slug' => 'el-pequeno-escenario-que-da-voz-a-nuevas-bandas',
                'excerpt' => 'Una agenda independiente abre sus puertas a músicos que están encontrando su propio sonido.',
                'category' => 'cultura',
                'image' => 'photo-1459749411175-04bf5292ceea',
                'alt' => 'Público disfrutando de un concierto en vivo',
                'featured' => false,
                'hours_ago' => 14,
                'body' => '<p>Hay lugares cuya importancia no se mide por el aforo, sino por las oportunidades que crean. Este espacio cultural apuesta por artistas emergentes y noches compartidas.</p><h2>Una escena que crece desde cerca</h2><p>La programación reúne música, encuentros y colaboraciones que ayudan a construir una comunidad creativa.</p>',
            ],
            [
                'title' => 'Parques de barrio que invitan a bajar el ritmo',
                'slug' => 'parques-de-barrio-que-invitan-a-bajar-el-ritmo',
                'excerpt' => 'Pequeños espacios verdes se convierten en puntos de encuentro para personas de todas las edades.',
                'category' => 'ciudad',
                'image' => 'photo-1519331379826-f10be5486c6f',
                'alt' => 'Sendero arbolado en un parque de la ciudad',
                'featured' => false,
                'hours_ago' => 22,
                'body' => '<p>Una banca a la sombra, un sendero para caminar y un espacio para conversar pueden cambiar la manera en que se vive una colonia.</p><h2>Espacios públicos para compartir</h2><p>Vecinas y vecinos se organizan para recuperar sus áreas verdes y llenar de vida los espacios comunes.</p>',
            ],
        ];

        foreach ($articles as $data) {
            $article = Article::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'author_name' => 'Redacción Click 21',
                    'category_id' => $categories[$data['category']]->id,
                    'excerpt' => $data['excerpt'],
                    'body' => $data['body'],
                    'featured_image' => 'https://images.unsplash.com/'.$data['image'].'?auto=format&fit=crop&w=1400&q=85',
                    'image_alt' => $data['alt'],
                    'status' => 'published',
                    'is_featured' => $data['featured'],
                    'published_at' => now()->subHours($data['hours_ago']),
                ],
            );

            if ($data['featured']) {
                HomepageSection::where('slug', 'en-portada')
                    ->first()
                    ->articles()
                    ->syncWithoutDetaching([$article->id => ['position' => 0]]);
            }

            if ($data['category'] === 'ciudad') {
                HomepageSection::where('slug', 'portada-ciudad')
                    ->first()
                    ->articles()
                    ->syncWithoutDetaching([$article->id => ['position' => $article->id]]);
            }

            if (in_array($data['category'], ['cultura', 'gastronomia'], true)) {
                HomepageSection::where('slug', 'cultura-y-sabores')
                    ->first()
                    ->articles()
                    ->syncWithoutDetaching([$article->id => ['position' => $article->id]]);
            }
        }
    }
}
