<?php

namespace Database\Seeders;

use App\Models\SavedItem;
use App\Models\User;
use App\Models\Post;
use App\Models\Product;
use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class SavedItemsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando items guardados...');

        // Obtener datos existentes
        $users = User::where('user_type', 'customer')->get();
        $posts = Post::all();
        $products = Product::all();
        $events = Event::all();

        $savedItems = [];
        $collections = ['favorites', 'read_later', 'wishlist', 'inspiration'];

        // 1. Usuarios guardan posts (para leer después o favoritos)
        foreach ($users as $user) {
            $postCount = min(rand(2, 6), $posts->count()); // No pedir más de los disponibles
            if ($postCount > 0) {
                $savedPosts = $posts->random($postCount);
                
                foreach ($savedPosts as $post) {
                    $savedItems[] = [
                        'user_id' => $user->id,
                        'savable_type' => 'App\Models\Post',
                        'savable_id' => $post->id,
                        'collection_name' => $collections[array_rand(['favorites', 'read_later'])],
                        'notes' => $this->getPostNotes($post->title),
                        'created_at' => Carbon::now()->subDays(rand(1, 15)),
                        'updated_at' => Carbon::now()->subDays(rand(0, 5))
                    ];
                }
            }
        }

        // 2. Usuarios guardan productos (lista de deseos)
        foreach ($users as $user) {
            $productCount = min(rand(1, 4), $products->count());
            if ($productCount > 0) {
                $savedProducts = $products->random($productCount);
                
                foreach ($savedProducts as $product) {
                    $savedItems[] = [
                        'user_id' => $user->id,
                        'savable_type' => 'App\Models\Product',
                        'savable_id' => $product->id,
                        'collection_name' => 'wishlist',
                        'notes' => $this->getProductNotes($product->name),
                        'created_at' => Carbon::now()->subDays(rand(1, 10)),
                        'updated_at' => Carbon::now()->subDays(rand(0, 3))
                    ];
                }
            }
        }

        // 3. Usuarios guardan eventos (para asistir)
        foreach ($users as $user) {
            $eventCount = min(rand(1, 3), $events->count());
            if ($eventCount > 0) {
                $savedEvents = $events->random($eventCount);
                
                foreach ($savedEvents as $event) {
                    $savedItems[] = [
                        'user_id' => $user->id,
                        'savable_type' => 'App\Models\Event',
                        'savable_id' => $event->id,
                        'collection_name' => 'favorites',
                        'notes' => $this->getEventNotes($event->title),
                        'created_at' => Carbon::now()->subDays(rand(1, 7)),
                        'updated_at' => Carbon::now()->subDays(rand(0, 2))
                    ];
                }
            }
        }

        // 4. Algunos artistas también guardan posts de inspiración
        $artists = User::where('user_type', 'artist')->get();
        foreach ($artists as $artist) {
            $inspirationCount = min(2, $posts->count());
            if ($inspirationCount > 0) {
                $inspirationPosts = $posts->random($inspirationCount);
                
                foreach ($inspirationPosts as $post) {
                    $savedItems[] = [
                        'user_id' => $artist->id,
                        'savable_type' => 'App\Models\Post',
                        'savable_id' => $post->id,
                        'collection_name' => 'inspiration',
                        'notes' => 'Inspiración para próximos proyectos',
                        'created_at' => Carbon::now()->subDays(rand(5, 20)),
                        'updated_at' => Carbon::now()->subDays(rand(2, 10))
                    ];
                }
            }
        }

        $created = 0;
        foreach ($savedItems as $item) {
            try {
                $existing = SavedItem::where([
                    'user_id' => $item['user_id'],
                    'savable_type' => $item['savable_type'],
                    'savable_id' => $item['savable_id']
                ])->first();
                
                if (!$existing) {
                    SavedItem::create($item);
                    $created++;
                }
            } catch (Exception $e) {
                // Continuar si hay error
            }
        }

        $this->command->info("🎉 Items guardados creados: {$created} saved items");

        // Resumen por tipo de contenido
        $summary = SavedItem::select('savable_type', DB::raw('count(*) as total'))
                           ->groupBy('savable_type')
                           ->get();
        
        $this->command->info("📊 Resumen por tipo de contenido:");
        foreach ($summary as $item) {
            $type = str_replace('App\Models\\', '', $item->savable_type);
            $this->command->info("   - {$type}: {$item->total} items guardados");
        }

        // Resumen por colección
        $collectionSummary = SavedItem::select('collection_name', DB::raw('count(*) as total'))
                                     ->groupBy('collection_name')
                                     ->get();
        
        $this->command->info("📁 Resumen por colección:");
        foreach ($collectionSummary as $item) {
            $this->command->info("   - {$item->collection_name}: {$item->total} items");
        }
    }

    private function getPostNotes($postTitle)
    {
        $notes = [
            "Interesante para leer más tarde",
            "Buena información sobre {$postTitle}",
            "Guardado para referencia futura",
            "Compartir con amigos interesados",
            "Investigación para proyecto personal"
        ];
        return $notes[array_rand($notes)];
    }

    private function getProductNotes($productName)
    {
        $notes = [
            "Posible regalo para cumpleaños",
            "Comprar cuando tenga presupuesto",
            "Perfecto para decorar mi estudio",
            "Comparar precios más tarde"
        ];
        return $notes[array_rand($notes)];
    }

    private function getEventNotes($eventTitle)
    {
        $notes = [
            "Confirmar disponibilidad para asistir",
            "Llevar a la familia",
            "Evento imperdible {$eventTitle}",
            "Coordinar con amigos"
        ];
        return $notes[array_rand($notes)];
    }
}