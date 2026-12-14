<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Contest;
use App\Models\ContestEntry;
use App\Models\HomepageSection;
use App\Models\SectionBanner;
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
            ['name' => 'Ciudad', 'slug' => 'portada-ciudad', 'position' => 1],
            ['name' => 'Cultura y sabores', 'slug' => 'cultura-y-sabores', 'position' => 2],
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
            [
                'title' => 'Una guía para descubrir Monterrey desde sus parques y plazas',
                'slug' => 'guia-descubrir-monterrey-parques-plazas',
                'excerpt' => 'Ejemplo editorial: ideas para recorrer los espacios públicos de la ciudad con otra mirada.',
                'category' => 'ciudad',
                'image' => 'photo-1500530855697-b586d89ba3ee',
                'alt' => 'Paisaje verde junto a un sendero para caminar',
                'featured' => false,
                'hours_ago' => 30,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>Una pausa en medio de la ciudad</h2><p>Un recorrido a pie permite observar detalles, hacer una pausa y encontrar nuevas formas de disfrutar los espacios compartidos.</p>',
            ],
            [
                'title' => 'Cultura a la vuelta de la esquina: espacios para encontrarnos',
                'slug' => 'cultura-espacios-para-encontrarnos',
                'excerpt' => 'Ejemplo editorial: música, talleres y actividades culturales para compartir en comunidad.',
                'category' => 'cultura',
                'image' => 'photo-1516280440614-37939bbacd81',
                'alt' => 'Artista en el escenario durante una presentación',
                'featured' => false,
                'hours_ago' => 38,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>La cultura también se construye cerca</h2><p>Conciertos, exposiciones y talleres son una invitación a descubrir nuevas voces y a compartir tiempo con otras personas.</p>',
            ],
            [
                'title' => 'Deporte de barrio: una invitación a participar en equipo',
                'slug' => 'deporte-de-barrio-participar-en-equipo',
                'excerpt' => 'Ejemplo editorial: el deporte recreativo puede abrir espacios para convivir y aprender.',
                'category' => 'deportes',
                'image' => 'photo-1517649763962-0c623066013b',
                'alt' => 'Personas corriendo en un parque',
                'featured' => false,
                'hours_ago' => 43,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>Jugar también es hacer comunidad</h2><p>Las actividades deportivas recreativas reúnen a personas de distintas edades y promueven hábitos saludables en un entorno compartido.</p>',
            ],
            [
                'title' => 'Cocina local con ingredientes de temporada',
                'slug' => 'cocina-local-ingredientes-de-temporada',
                'excerpt' => 'Ejemplo editorial: una mirada a los productos que inspiran nuevas recetas y conversaciones.',
                'category' => 'gastronomia',
                'image' => 'photo-1498837167922-ddd27525d352',
                'alt' => 'Ingredientes frescos acomodados sobre una mesa',
                'featured' => false,
                'hours_ago' => 50,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>El gusto por lo cercano</h2><p>Elegir productos de temporada es una forma sencilla de explorar sabores, probar recetas nuevas y apreciar el trabajo detrás de cada ingrediente.</p>',
            ],
            [
                'title' => 'Seguridad cotidiana: hábitos simples para caminar con confianza',
                'slug' => 'seguridad-cotidiana-caminar-con-confianza',
                'excerpt' => 'Ejemplo editorial: recomendaciones generales para planear trayectos y mantenerse en contacto.',
                'category' => 'seguridad',
                'image' => 'photo-1519608487953-e999c86e7455',
                'alt' => 'Calle iluminada al anochecer',
                'featured' => false,
                'hours_ago' => 59,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>Planear antes de salir</h2><p>Compartir el trayecto con alguien de confianza, elegir rutas conocidas y mantener el teléfono disponible son hábitos generales que pueden ayudar a organizar una salida.</p>',
            ],
            [
                'title' => 'Pequeños comercios y la identidad de cada barrio',
                'slug' => 'pequenos-comercios-identidad-cada-barrio',
                'excerpt' => 'Ejemplo editorial: los negocios locales forman parte de la vida diaria de sus comunidades.',
                'category' => 'ciudad',
                'image' => 'photo-1441986300917-64674bd600d8',
                'alt' => 'Interior de un pequeño comercio',
                'featured' => false,
                'hours_ago' => 68,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>Historias detrás de una cortina abierta</h2><p>Un comercio de barrio puede ser punto de encuentro, espacio de conversación y parte del paisaje cotidiano de quienes viven cerca.</p>',
            ],
            [
                'title' => 'Talleres abiertos para aprender, crear y compartir',
                'slug' => 'talleres-abiertos-aprender-crear-compartir',
                'excerpt' => 'Ejemplo editorial: propuestas creativas que invitan a probar una actividad nueva.',
                'category' => 'cultura',
                'image' => 'photo-1513364776144-60967b0f800f',
                'alt' => 'Materiales de arte preparados para un taller',
                'featured' => false,
                'hours_ago' => 76,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>Hacer algo con las manos</h2><p>Los talleres permiten experimentar con materiales, aprender técnicas y compartir ideas en un ambiente abierto a personas principiantes.</p>',
            ],
            [
                'title' => 'Una ruta de sabores para guardar y compartir',
                'slug' => 'ruta-de-sabores-para-guardar-y-compartir',
                'excerpt' => 'Ejemplo editorial: una invitación a explorar propuestas gastronómicas con calma.',
                'category' => 'gastronomia',
                'image' => 'photo-1414235077428-338989a2e8c0',
                'alt' => 'Mesa preparada para compartir una comida',
                'featured' => false,
                'hours_ago' => 88,
                'body' => '<p>Contenido de muestra para probar la publicación de noticias en Click 21.</p><h2>Un mapa que se arma bocado a bocado</h2><p>Explorar distintos lugares para comer también permite descubrir técnicas, ingredientes y formas distintas de reunirse alrededor de la mesa.</p>',
            ],
            [
                'title' => 'Voces del mercado: así despierta el corazón comercial de la ciudad',
                'slug' => 'voces-del-mercado-corazon-comercial-ciudad',
                'excerpt' => 'Reportaje en video con comerciantes, cocineras y familias que mantienen vivo el mercado local.',
                'category' => 'ciudad',
                'image' => 'photo-1488459716781-31db52582fe9',
                'alt' => 'Puestos coloridos de frutas y verduras en un mercado tradicional',
                'featured' => false,
                'is_reportaje' => true,
                'video_source' => 'url',
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
                'hours_ago' => 5,
                'body' => '<p>Desde las cinco de la mañana, los pasillos del mercado comienzan a llenarse de aromas, saludos y cajas recién bajadas del camión.</p><h2>Oficios que pasan de generación en generación</h2><p>En este reportaje recorremos tres puestos emblemáticos para escuchar cómo ha cambiado el comercio de barrio y qué mantiene fiel a su clientela.</p>',
            ],
            [
                'title' => 'Detrás del telón: la compañía independiente que ensaya de noche',
                'slug' => 'detras-del-telon-compania-independiente-noche',
                'excerpt' => 'Crónica audiovisual sobre cómo se monta una obra comunitaria con recursos propios.',
                'category' => 'cultura',
                'image' => 'photo-1503095396549-807759245b35',
                'alt' => 'Escenario teatral iluminado antes de iniciar una función',
                'featured' => false,
                'is_reportaje' => true,
                'video_source' => 'url',
                'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'hours_ago' => 11,
                'body' => '<p>Cuando la ciudad baja las cortinas, un grupo de actores y tramoyistas enciende las luces de un foro independiente para afinar cada escena.</p><h2>Teatro hecho a pulso</h2><p>Acompañamos su ensayo general en video para conocer el trabajo colectivo que sostiene cada función.</p>',
            ],
            [
                'title' => 'Ciclistas urbanos: un recorrido por las rutas que conectan la ciudad',
                'slug' => 'ciclistas-urbanos-rutas-conectan-ciudad',
                'excerpt' => 'Documentamos una rodada matutina para entender los retos y alegrías de pedalear en la ciudad.',
                'category' => 'deportes',
                'image' => 'photo-1541625602330-2277a4c46182',
                'alt' => 'Grupo de ciclistas rodando al amanecer por una avenida',
                'featured' => false,
                'is_reportaje' => true,
                'video_source' => 'url',
                'video_url' => 'https://www.facebook.com/facebook/videos/10153231379946729/',
                'hours_ago' => 18,
                'body' => '<p>Cada domingo por la mañana, decenas de ciclistas toman las avenidas principales para demostrar que otra movilidad es posible.</p><h2>Comunidad sobre dos ruedas</h2><p>Conversamos con organizadores y participantes sobre seguridad vial, convivencia y los trayectos favoritos de la comunidad.</p>',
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
                    'is_reportaje' => $data['is_reportaje'] ?? false,
                    'video_source' => $data['video_source'] ?? null,
                    'video_url' => $data['video_url'] ?? null,
                    'published_at' => now()->subHours($data['hours_ago']),
                ],
            );

            if ($data['category'] === 'ciudad' && ! $article->is_featured) {
                $this->addArticleToSection($article, HomepageSection::where('slug', 'portada-ciudad')->firstOrFail());
            }

            if (in_array($data['category'], ['cultura', 'gastronomia'], true)) {
                $this->addArticleToSection($article, HomepageSection::where('slug', 'cultura-y-sabores')->firstOrFail());
            }
        }

        $ciudadSection = HomepageSection::where('slug', 'portada-ciudad')->first();
        if ($ciudadSection) {
            SectionBanner::firstOrCreate(
                [
                    'homepage_section_id' => $ciudadSection->id,
                    'title' => 'Café del Centro · Desayunos y pan artesanal',
                ],
                [
                    'image_path' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=85',
                    'target_url' => 'https://click21.test',
                    'position' => 2,
                    'is_active' => true,
                ],
            );
        }

        $culturaSection = HomepageSection::where('slug', 'cultura-y-sabores')->first();
        if ($culturaSection) {
            SectionBanner::firstOrCreate(
                [
                    'homepage_section_id' => $culturaSection->id,
                    'title' => 'Librería Barrio · Lecturas independientes',
                ],
                [
                    'image_path' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=85',
                    'target_url' => 'https://click21.test',
                    'position' => 1,
                    'is_active' => true,
                ],
            );
        }

        SectionBanner::firstOrCreate(
            [
                'placement' => 'full_width',
                'title' => 'Festival Gastronómico de la Ciudad · Fin de semana',
            ],
            [
                'homepage_section_id' => null,
                'image_path' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1600&q=85',
                'target_url' => 'https://click21.test',
                'position' => 0,
                'is_active' => true,
            ],
        );

        $cafeContest = Contest::firstOrCreate(
            ['slug' => 'desayuno-doble-cafe-del-centro'],
            [
                'title' => 'Desayuno para dos en Café del Centro',
                'sponsor_name' => 'Café del Centro',
                'sponsor_url' => 'https://www.facebook.com',
                'prize' => '1 vale por desayuno completo para 2 personas + café de especialidad',
                'description' => "1. Seguir a Click 21 Noticias y Café del Centro en Facebook.\n2. Registrarte con tu nombre completo y correo.\n3. El ganador se anunciará en vivo usando nuestra ruleta digital.",
                'image_path' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=85',
                'max_entries' => 50,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addDays(10),
                'is_active' => true,
            ],
        );

        foreach ([
            ['participant_name' => 'Mariana López', 'email' => 'mariana.lopez@example.com', 'phone' => '5512345678', 'facebook_handle' => 'Mariana López', 'ticket_code' => 'C21-A1021'],
            ['participant_name' => 'Carlos Mendoza', 'email' => 'carlos.mendoza@example.com', 'phone' => '5523456789', 'facebook_handle' => 'Carlos M.', 'ticket_code' => 'C21-B2042'],
            ['participant_name' => 'Sofía Ramírez', 'email' => 'sofia.ramirez@example.com', 'phone' => '5534567890', 'facebook_handle' => 'Sofi Ramírez', 'ticket_code' => 'C21-C3063'],
            ['participant_name' => 'Diego Herrera', 'email' => 'diego.herrera@example.com', 'phone' => '5545678901', 'facebook_handle' => 'Diego H.', 'ticket_code' => 'C21-D4084'],
            ['participant_name' => 'Valeria Cruz', 'email' => 'valeria.cruz@example.com', 'phone' => '5556789012', 'facebook_handle' => 'Val Cruz', 'ticket_code' => 'C21-E5105'],
            ['participant_name' => 'Andrés Torres', 'email' => 'andres.torres@example.com', 'phone' => '5567890123', 'facebook_handle' => 'Andrés T.', 'ticket_code' => 'C21-F6126'],
            ['participant_name' => 'Fernanda Ortiz', 'email' => 'fernanda.ortiz@example.com', 'phone' => '5571234567', 'facebook_handle' => 'Fer Ortiz', 'ticket_code' => 'C21-G7147'],
            ['participant_name' => 'Javier Morales', 'email' => 'javier.morales@example.com', 'phone' => '5582345678', 'facebook_handle' => 'Javi Morales', 'ticket_code' => 'C21-H8168'],
            ['participant_name' => 'Paola Castillo', 'email' => 'paola.castillo@example.com', 'phone' => '5593456789', 'facebook_handle' => 'Pao Castillo', 'ticket_code' => 'C21-J9189'],
            ['participant_name' => 'Ricardo Vega', 'email' => 'ricardo.vega@example.com', 'phone' => '5519876543', 'facebook_handle' => 'Rich Vega', 'ticket_code' => 'C21-K1201'],
            ['participant_name' => 'Camila Navarro', 'email' => 'camila.navarro@example.com', 'phone' => '5528765432', 'facebook_handle' => 'Cami Navarro', 'ticket_code' => 'C21-L2312'],
            ['participant_name' => 'Emiliano Rojas', 'email' => 'emiliano.rojas@example.com', 'phone' => '5537654321', 'facebook_handle' => 'Emi Rojas', 'ticket_code' => 'C21-M3423'],
        ] as $entryData) {
            ContestEntry::firstOrCreate(
                ['contest_id' => $cafeContest->id, 'email' => $entryData['email']],
                $entryData,
            );
        }

        $libreriaContest = Contest::firstOrCreate(
            ['slug' => 'paquete-lecturas-libreria-barrio'],
            [
                'title' => 'Paquete de libros independientes · Librería Barrio',
                'sponsor_name' => 'Librería Barrio',
                'sponsor_url' => 'https://www.instagram.com',
                'prize' => '3 libros de autores locales + separador artesanal',
                'description' => "Participa registrándote antes de la fecha de cierre. Cupo limitado a 30 seguidores.",
                'image_path' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=85',
                'max_entries' => 30,
                'starts_at' => now()->subHours(12),
                'ends_at' => now()->addDays(7),
                'is_active' => true,
            ],
        );

        foreach ([
            ['participant_name' => 'Elena Gómez', 'email' => 'elena.gomez@example.com', 'facebook_handle' => 'Elena G.', 'ticket_code' => 'C21-LB101'],
            ['participant_name' => 'Mateo Silva', 'email' => 'mateo.silva@example.com', 'facebook_handle' => 'Mateo Silva', 'ticket_code' => 'C21-LB102'],
            ['participant_name' => 'Renata Díaz', 'email' => 'renata.diaz@example.com', 'facebook_handle' => 'Reni Díaz', 'ticket_code' => 'C21-LB103'],
            ['participant_name' => 'Hugo Méndez', 'email' => 'hugo.mendez@example.com', 'facebook_handle' => 'Hugo M.', 'ticket_code' => 'C21-LB104'],
            ['participant_name' => 'Ximena León', 'email' => 'ximena.leon@example.com', 'facebook_handle' => 'Xime León', 'ticket_code' => 'C21-LB105'],
            ['participant_name' => 'Tomás Aguilar', 'email' => 'tomas.aguilar@example.com', 'facebook_handle' => 'Tomás A.', 'ticket_code' => 'C21-LB106'],
            ['participant_name' => 'Daniela Ponce', 'email' => 'daniela.ponce@example.com', 'facebook_handle' => 'Dani Ponce', 'ticket_code' => 'C21-LB107'],
            ['participant_name' => 'Sebastián Paredes', 'email' => 'sebastian.paredes@example.com', 'facebook_handle' => 'Sebas P.', 'ticket_code' => 'C21-LB108'],
        ] as $entryData) {
            ContestEntry::firstOrCreate(
                ['contest_id' => $libreriaContest->id, 'email' => $entryData['email']],
                $entryData,
            );
        }

        $tacosContest = Contest::firstOrCreate(
            ['slug' => 'orden-familiar-taqueria-el-portal'],
            [
                'title' => 'Noche de tacos para 4 personas en El Portal',
                'sponsor_name' => 'Taquería El Portal',
                'sponsor_url' => 'https://www.facebook.com',
                'prize' => '1 charola familiar de 20 tacos + aguas frescas',
                'description' => "Regístrate y sigue la transmisión en vivo de Click 21 este viernes.",
                'image_path' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=1200&q=85',
                'max_entries' => 80,
                'starts_at' => now()->subDays(2),
                'ends_at' => now()->addDays(5),
                'is_active' => true,
            ],
        );

        foreach ([
            ['participant_name' => 'Alejandra Ruiz', 'email' => 'ale.ruiz@example.com', 'facebook_handle' => 'Ale Ruiz', 'ticket_code' => 'C21-TP201'],
            ['participant_name' => 'Bruno Chávez', 'email' => 'bruno.chavez@example.com', 'facebook_handle' => 'Bruno Ch.', 'ticket_code' => 'C21-TP202'],
            ['participant_name' => 'Natalia Soto', 'email' => 'natalia.soto@example.com', 'facebook_handle' => 'Nat Soto', 'ticket_code' => 'C21-TP203'],
            ['participant_name' => 'Óscar Salinas', 'email' => 'oscar.salinas@example.com', 'facebook_handle' => 'Óscar S.', 'ticket_code' => 'C21-TP204'],
            ['participant_name' => 'Gabriela Ibarra', 'email' => 'gaby.ibarra@example.com', 'facebook_handle' => 'Gaby Ibarra', 'ticket_code' => 'C21-TP205'],
        ] as $entryData) {
            ContestEntry::firstOrCreate(
                ['contest_id' => $tacosContest->id, 'email' => $entryData['email']],
                $entryData,
            );
        }

        $barberContest = Contest::firstOrCreate(
            ['slug' => 'cambio-de-look-barberia-21'],
            [
                'title' => 'Corte, barba y kit de cuidado en Barbería 21',
                'sponsor_name' => 'Barbería 21',
                'sponsor_url' => 'https://www.instagram.com',
                'prize' => '2 servicios completos de corte + barba + bálsamo artesanal',
                'description' => "Válido para seguidores mayores de 18 años en la zona centro.",
                'image_path' => 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&w=1200&q=85',
                'max_entries' => null,
                'starts_at' => now()->subDays(1),
                'ends_at' => now()->addDays(14),
                'is_active' => true,
            ],
        );

        foreach ([
            ['participant_name' => 'Luis Ángel Peña', 'email' => 'luis.pena@example.com', 'facebook_handle' => 'Luis Peña', 'ticket_code' => 'C21-BB301'],
            ['participant_name' => 'Héctor Ríos', 'email' => 'hector.rios@example.com', 'facebook_handle' => 'Héctor Ríos', 'ticket_code' => 'C21-BB302'],
            ['participant_name' => 'Marco Flores', 'email' => 'marco.flores@example.com', 'facebook_handle' => 'Marco F.', 'ticket_code' => 'C21-BB303'],
            ['participant_name' => 'Iván Guerrero', 'email' => 'ivan.guerrero@example.com', 'facebook_handle' => 'Iván G.', 'ticket_code' => 'C21-BB304'],
        ] as $entryData) {
            ContestEntry::firstOrCreate(
                ['contest_id' => $barberContest->id, 'email' => $entryData['email']],
                $entryData,
            );
        }

        $closedContest = Contest::firstOrCreate(
            ['slug' => 'boletos-concierto-acustico-foro-local'],
            [
                'title' => 'Pases dobles para noche acústica en Foro Local',
                'sponsor_name' => 'Foro Local',
                'sponsor_url' => 'https://www.facebook.com',
                'prize' => '2 pases dobles VIP para el concierto de fin de mes',
                'description' => 'Dinámica cerrada con ganador seleccionado en vivo.',
                'image_path' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=1200&q=85',
                'max_entries' => 40,
                'starts_at' => now()->subDays(10),
                'ends_at' => now()->subDay(),
                'is_active' => true,
            ],
        );

        $closedWinner = ContestEntry::firstOrCreate(
            ['contest_id' => $closedContest->id, 'email' => 'lucia.vargas@example.com'],
            [
                'participant_name' => 'Lucía Vargas',
                'phone' => '5578901234',
                'facebook_handle' => 'Lucía Vargas',
                'ticket_code' => 'C21-W9901',
            ],
        );

        if (! $closedContest->winner_entry_id) {
            $closedContest->update([
                'winner_entry_id' => $closedWinner->id,
                'drawn_at' => now()->subHours(6),
            ]);
        }
    }

    private function addArticleToSection(Article $article, HomepageSection $section): void
    {
        if ($section->articles()->whereKey($article->id)->exists()) {
            return;
        }

        $position = ((int) $section->articles()->max('homepage_section_article.position')) + 1;
        $section->articles()->attach($article->id, ['position' => $position]);
    }
}
