<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Product;
use App\Models\Category;
use App\Models\Post;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // Eventos destacados (próximos 7 días) con relaciones
            $featuredEvents = Event::with(['post', 'post.category', 'location'])
                ->where('start_date', '>=', now())
                ->where('start_date', '<=', now()->addDays(7))
                ->orderBy('start_date')
                ->limit(6)
                ->get()
                ->map(function ($event) {
                    // Asegurar que tenemos los datos del post
                    if ($event->post) {
                        $event->title = $event->post->title;
                        $event->description = $event->post->description;
                        $event->featured_image = $event->post->featured_image;
                        $event->category = $event->post->category;
                    } else {
                        // Datos por defecto si no hay post relacionado
                        $event->title = $event->title ?? 'Evento Cultural';
                        $event->description = $event->description ?? 'Descubre este evento cultural en Popayán';
                        $event->featured_image = $event->featured_image ?? null;
                        $event->category = (object)['name' => 'Evento Cultural'];
                    }
                    return $event;
                });

            // Productos destacados (en stock)
            $featuredProducts = Product::with(['post', 'post.category', 'images'])
                ->where('stock_quantity', '>', 0)
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get()
                ->map(function ($product) {
                    // Asegurar que tenemos los datos del post
                    if ($product->post) {
                        $product->name = $product->post->title;
                        $product->description = $product->post->description;
                        $product->featured_image = $product->post->featured_image;
                        $product->category = $product->post->category;
                    } else {
                        // Datos por defecto si no hay post relacionado
                        $product->name = $product->name ?? 'Producto Artesanal';
                        $product->description = $product->description ?? 'Producto artesanal único de Popayán';
                        $product->featured_image = $product->featured_image ?? null;
                        $product->category = (object)['name' => 'Artesanía'];
                    }
                    return $product;
                });

            // Categorías principales para eventos y productos
            $categories = Category::where('status', 'active')
                ->whereIn('type', ['event', 'product', 'post'])
                ->orderBy('name')
                ->limit(8)
                ->get();

            // Posts recientes (incluyendo eventos y productos)
            $recentPosts = Post::with(['category'])
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->orderBy('published_at', 'desc')
                ->limit(3)
                ->get();

        } catch (\Exception $e) {
            // Si hay error en la base de datos, usar datos de ejemplo
            return $this->getFallbackData();
        }

        return view('home', compact(
            'featuredEvents',
            'featuredProducts', 
            'categories',
            'recentPosts'
        ));
    }

    /**
     * Método alternativo para desarrollo
     */
    public function indexWithFallback()
    {
        try {
            return $this->index();
        } catch (\Exception $e) {
            // Fallback con datos de ejemplo para desarrollo
            return $this->getFallbackData();
        }
    }

    /**
     * Datos de ejemplo para desarrollo
     */
    private function getFallbackData()
    {
        // Eventos de ejemplo
        $featuredEvents = collect([
            (object)[
                'title' => 'Festival de Música Colonial',
                'short_description' => 'Disfruta de la mejor música colonial en el centro histórico',
                'start_date' => now()->addDays(2),
                'price' => 0,
                'location' => (object)['name' => 'Teatro Municipal'],
                'category' => (object)['name' => 'Música'],
                'featured_image' => null
            ],
            (object)[
                'title' => 'Exposición de Arte Moderno',
                'short_description' => 'Obras de artistas payaneses contemporáneos',
                'start_date' => now()->addDays(5),
                'price' => 15000,
                'location' => (object)['name' => 'Casa de la Cultura'],
                'category' => (object)['name' => 'Artes Visuales'],
                'featured_image' => null
            ],
            (object)[
                'title' => 'Taller de Cerámica Tradicional',
                'short_description' => 'Aprende técnicas ancestrales de cerámica',
                'start_date' => now()->addDays(3),
                'price' => 50000,
                'location' => (object)['name' => 'Taller Artesanal'],
                'category' => (object)['name' => 'Artesanías'],
                'featured_image' => null
            ]
        ]);

        // Productos de ejemplo
        $featuredProducts = collect([
            (object)[
                'name' => 'Sombrero Vueltiao Artesanal',
                'short_description' => 'Elaborado con técnicas tradicionales',
                'price' => 85000,
                'compare_price' => 100000,
                'stock_quantity' => 5,
                'category' => (object)['name' => 'Textiles'],
                'images' => collect()
            ],
            (object)[
                'name' => 'Cerámica Precolombina',
                'short_description' => 'Réplica de piezas arqueológicas',
                'price' => 120000,
                'compare_price' => null,
                'stock_quantity' => 3,
                'category' => (object)['name' => 'Cerámica'],
                'images' => collect()
            ],
            (object)[
                'name' => 'Mochila Wayúu',
                'short_description' => 'Tejida a mano por artesanas indígenas',
                'price' => 95000,
                'compare_price' => 110000,
                'stock_quantity' => 7,
                'category' => (object)['name' => 'Textiles'],
                'images' => collect()
            ]
        ]);

        // Categorías de ejemplo
        $categories = collect([
            (object)[
                'name' => 'Música en Vivo',
                'slug' => 'musica',
                'description' => 'Conciertos y presentaciones musicales',
                'type' => 'event',
                'icon' => 'music'
            ],
            (object)[
                'name' => 'Teatro y Danza',
                'slug' => 'teatro',
                'description' => 'Obras teatrales y presentaciones de danza',
                'type' => 'event',
                'icon' => 'theater'
            ],
            (object)[
                'name' => 'Textiles',
                'slug' => 'textiles',
                'description' => 'Tejidos y bordados tradicionales',
                'type' => 'product',
                'icon' => 'textile'
            ],
            (object)[
                'name' => 'Cerámica',
                'slug' => 'ceramica',
                'description' => 'Alfarería y cerámica artesanal',
                'type' => 'product',
                'icon' => 'ceramic'
            ],
            (object)[
                'name' => 'Gastronomía',
                'slug' => 'gastronomia',
                'description' => 'Sabores tradicionales de Popayán',
                'type' => 'event',
                'icon' => 'food'
            ]
        ]);

        // Posts de ejemplo
        $recentPosts = collect([
            (object)[
                'title' => 'La Historia del Sombrero Vueltiao',
                'excerpt' => 'Conoce la tradición detrás de esta icónica pieza artesanal',
                'published_at' => now()->subDays(2),
                'view_count' => 150,
                'like_count' => 45,
                'category' => (object)['name' => 'Artesanías'],
                'featured_image' => null
            ],
            (object)[
                'title' => 'Festival de Música Andina 2024',
                'excerpt' => 'Todo lo que necesitas saber sobre el festival más importante',
                'published_at' => now()->subDays(5),
                'view_count' => 320,
                'like_count' => 89,
                'category' => (object)['name' => 'Música'],
                'featured_image' => null
            ]
        ]);

        return view('home', compact(
            'featuredEvents',
            'featuredProducts', 
            'categories',
            'recentPosts'
        ));
    }
}