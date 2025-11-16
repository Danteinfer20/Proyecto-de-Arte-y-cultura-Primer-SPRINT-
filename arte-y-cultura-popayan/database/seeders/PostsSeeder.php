<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\ContentType;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PostsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando posts de arte y cultura...');

        // Obtener IDs existentes
        $admin = User::where('user_type', 'admin')->first();
        $organizer = User::where('user_type', 'organizer')->first();
        $artist = User::where('user_type', 'artist')->first();
        
        $categoriaArte = Category::where('name', 'like', '%Artes Visuales%')->first();
        $categoriaMusica = Category::where('name', 'like', '%Música%')->first();
        $categoriaPatrimonio = Category::where('name', 'like', '%Patrimonio%')->first();
        
        $tipoNoticia = ContentType::where('name', 'like', '%Noticia%')->first();
        $tipoObra = ContentType::where('name', 'like', '%Obra de Arte%')->first();
        $tipoTutorial = ContentType::where('name', 'like', '%Tutorial%')->first();
        $tipoArtista = ContentType::where('name', 'like', '%Artista Destacado%')->first();

        $posts = [
            // NOTICIA CULTURAL
            [
                'user_id' => $organizer->id ?? 2,
                'category_id' => $categoriaPatrimonio->id ?? 7,
                'content_type_id' => $tipoNoticia->id ?? 1,
                'title' => 'Restauración del Teatro Municipal de Popayán',
                'slug' => 'restauracion-teatro-municipal-popayan',
                'content' => 'El Teatro Municipal de Popayán, joya arquitectónica de la ciudad, iniciará un proceso de restauración integral el próximo mes. Este proyecto busca preservar el patrimonio cultural y mejorar las instalaciones para eventos artísticos.

## Detalles del Proyecto
- **Inversión**: $2.500 millones
- **Duración**: 8 meses
- **Mejoras**: Sistema de sonido, iluminación y butacas

La restauración permitirá que este emblemático espacio continúe siendo el corazón cultural de Popayán.',
                'excerpt' => 'Inicia proceso de restauración del emblemático Teatro Municipal de Popayán con inversión de $2.500 millones.',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(5),
                'view_count' => 156,
                'like_count' => 34,
                'share_count' => 12
            ],
            // OBRA DE ARTE
            [
                'user_id' => $artist->id ?? 4,
                'category_id' => $categoriaArte->id ?? 1,
                'content_type_id' => $tipoObra->id ?? 3,
                'title' => 'Serie "Colores del Cauca" - Acuarela',
                'slug' => 'serie-colores-cauca-acuarela',
                'content' => 'Presento mi más reciente serie de acuarelas inspirada en los paisajes y la cultura del departamento del Cauca.

## Obras incluidas:
1. **"Amanecer en Puracé"** - Captura los primeros rayos de sol en el volcán
2. **"Mercado de Popayán"** - Escena vibrante del mercado tradicional
3. **"Danza de la Conquista"** - Representación de danza folclórica

Cada obra busca transmitir la riqueza cultural y natural de nuestra región.',
                'excerpt' => 'Nueva serie de acuarelas inspirada en los paisajes y cultura del Cauca.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => Carbon::now()->subDays(2),
                'view_count' => 89,
                'like_count' => 23,
                'share_count' => 8
            ],
            // TUTORIAL
            [
                'user_id' => $artist->id ?? 4,
                'category_id' => $categoriaArte->id ?? 1,
                'content_type_id' => $tipoTutorial->id ?? 5,
                'title' => 'Tutorial: Técnicas Básicas de Acuarela',
                'slug' => 'tutorial-tecnicas-basicas-acuarela',
                'content' => 'En este tutorial aprenderás las técnicas fundamentales para comenzar en el mundo de la acuarela.

## Materiales necesarios:
- Papel para acuarela (300g)
- Pinceles redondos y planos
- Acuarelas en tubo o pastilla
- Recipiente para agua

## Técnicas a practicar:
1. **Lavado plano** - Fondos uniformes
2. **Degradado** - Transiciones suaves
3. **Húmedo sobre húmedo** - Efectos difusos

¡Perfecto para principiantes!',
                'excerpt' => 'Aprende técnicas básicas de acuarela paso a paso. Guía para principiantes.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => Carbon::now()->subDays(1),
                'view_count' => 67,
                'like_count' => 15,
                'share_count' => 5
            ],
            // ARTISTA DESTACADO
            [
                'user_id' => $admin->id ?? 1,
                'category_id' => $categoriaMusica->id ?? 2,
                'content_type_id' => $tipoArtista->id ?? 4,
                'title' => 'Artista del Mes: Javier López - Músico Andino',
                'slug' => 'artista-mes-javier-lopez-musico-andino',
                'content' => 'Este mes destacamos a **Javier López**, músico payanés dedicado a preservar y difundir la música andina.

## Trayectoria:
- **Formación**: Conservatorio de Música de Popayán
- **Especialidad**: Instrumentos andinos (quena, zampoña, charango)
- **Proyectos**: Director de la Orquesta Sinfónica de Popayán

## Próximos eventos:
- Concierto en el Teatro Municipal (15 de noviembre)
- Taller de instrumentos andinos (20 de noviembre)

"La música andina es el alma de nuestros pueblos" - Javier López',
                'excerpt' => 'Conoce a Javier López, músico dedicado a preservar la tradición andina en Popayán.',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(3),
                'view_count' => 124,
                'like_count' => 28,
                'share_count' => 9
            ],
            // NOTICIA DE EVENTO
            [
                'user_id' => $organizer->id ?? 2,
                'category_id' => $categoriaMusica->id ?? 2,
                'content_type_id' => $tipoNoticia->id ?? 1,
                'title' => 'Festival de Música Andina 2024 - Confirmados',
                'slug' => 'festival-musica-andina-2024-confirmados',
                'content' => 'Se confirman los detalles del **Festival de Música Andina 2024** que se llevará a cabo en Popayán.

## Artistas confirmados:
- Grupo Andino "Kuntur"
- Solista María González
- Ensamble Folclórico "Ayllu"
- Orquesta Sinfónica de Popayán

## Fecha y lugar:
- **Fecha**: 25 de noviembre, 2024
- **Lugar**: Parque Caldas
- **Hora**: 2:00 PM - 8:00 PM

Evento gratuito para toda la familia.',
                'excerpt' => 'Conoce los artistas confirmados para el Festival de Música Andina 2024 en Popayán.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => Carbon::now()->subDays(7),
                'view_count' => 203,
                'like_count' => 45,
                'share_count' => 18
            ]
        ];

        $created = 0;
        foreach ($posts as $post) {
            $existing = Post::where('slug', $post['slug'])->first();
            if (!$existing) {
                $newPost = Post::create($post);
                $this->command->info("✅ Creado: {$post['title']}");
                $created++;
                
                // Asignar tags aleatorios (opcional)
                $tags = Tag::inRandomOrder()->limit(3)->get();
                $newPost->tags()->attach($tags);
                
            } else {
                $this->command->info("⏭️  Ya existe: {$post['title']}");
            }
        }

        $this->command->info("🎉 Posts creados: {$created} nuevos de " . count($posts));
    }
}