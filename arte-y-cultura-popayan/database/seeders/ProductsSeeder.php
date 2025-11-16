<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando productos y artesanías...');

        // Obtener IDs existentes
        $artistas = User::where('user_type', 'artist')->get();
        $categoriaArtesanias = Category::where('name', 'like', '%Artesanías%')->first();
        $categoriaArte = Category::where('name', 'like', '%Artes Visuales%')->first();
        $categoriaGastronomia = Category::where('name', 'like', '%Gastronomía%')->first();

        $products = [
            // ARTESANÍAS
            [
                'user_id' => $artistas[0]->id ?? 4,
                'category_id' => $categoriaArtesanias->id ?? 6,
                'name' => 'Mochila Wayúu Tradicional',
                'slug' => 'mochila-wayuu-tradicional',
                'description' => 'Hermosa mochila wayúu tejida a mano con técnicas ancestrales. Cada pieza es única y lleva consigo la tradición de la cultura wayúu.',
                'short_description' => 'Mochila wayúu tejida a mano, arte tradicional colombiano',
                'price' => 85000.00,
                'compare_price' => 120000.00,
                'cost_price' => 45000.00,
                'sku' => 'ART-001',
                'barcode' => '789123456001',
                'stock_quantity' => 5,
                'low_stock_threshold' => 2,
                'track_quantity' => true,
                'is_visible' => true,
                'is_featured' => true,
                'is_digital' => false,
                'weight' => 0.5,
                'dimensions' => '{"length": 25, "width": 20, "height": 15}',
                'published_at' => Carbon::now()->subDays(10),
                'view_count' => 45
            ],
            [
                'user_id' => $artistas[0]->id ?? 4,
                'category_id' => $categoriaArtesanias->id ?? 6,
                'name' => 'Sombrero Vueltiao - Torsal',
                'slug' => 'sombrero-vueltiao-torsal',
                'description' => 'Auténtico sombrero vueltiao torsal, elaborado con caña flecha por artesanos zenú. Símbolo de la cultura colombiana.',
                'short_description' => 'Sombrero vueltiao torsal, artesanía zenú tradicional',
                'price' => 120000.00,
                'compare_price' => 180000.00,
                'cost_price' => 65000.00,
                'sku' => 'ART-002',
                'barcode' => '789123456002',
                'stock_quantity' => 3,
                'low_stock_threshold' => 1,
                'track_quantity' => true,
                'is_visible' => true,
                'is_featured' => false,
                'is_digital' => false,
                'weight' => 0.3,
                'dimensions' => '{"diameter": 45, "height": 12}',
                'published_at' => Carbon::now()->subDays(7),
                'view_count' => 32
            ],
            // OBRAS DE ARTE
            [
                'user_id' => $artistas[1]->id ?? 5,
                'category_id' => $categoriaArte->id ?? 1,
                'name' => 'Acuarela "Atardecer en Popayán"',
                'slug' => 'acuarela-atardecer-popayan',
                'description' => 'Pintura en acuarela que captura la belleza del atardecer sobre los tejados del centro histórico de Popayán. Obra original firmada.',
                'short_description' => 'Acuarela original del centro histórico de Popayán',
                'price' => 250000.00,
                'compare_price' => 350000.00,
                'cost_price' => 80000.00,
                'sku' => 'ART-003',
                'barcode' => '789123456003',
                'stock_quantity' => 1,
                'low_stock_threshold' => 0,
                'track_quantity' => true,
                'is_visible' => true,
                'is_featured' => true,
                'is_digital' => false,
                'weight' => 0.8,
                'dimensions' => '{"length": 40, "width": 30, "height": 2}',
                'published_at' => Carbon::now()->subDays(5),
                'view_count' => 78
            ],
            [
                'user_id' => $artistas[2]->id ?? 6,
                'category_id' => $categoriaArte->id ?? 1,
                'name' => 'Escultura en Madera "Danzante"',
                'slug' => 'escultura-madera-danzante',
                'description' => 'Escultura tallada en madera de cedro que representa un danzante folclórico. Pieza única con acabado natural.',
                'short_description' => 'Escultura en madera de danzante folclórico',
                'price' => 450000.00,
                'compare_price' => 600000.00,
                'cost_price' => 150000.00,
                'sku' => 'ART-004',
                'barcode' => '789123456004',
                'stock_quantity' => 1,
                'low_stock_threshold' => 0,
                'track_quantity' => true,
                'is_visible' => true,
                'is_featured' => false,
                'is_digital' => false,
                'weight' => 2.5,
                'dimensions' => '{"length": 25, "width": 15, "height": 40}',
                'published_at' => Carbon::now()->subDays(3),
                'view_count' => 56
            ],
            // PRODUCTOS GASTRONÓMICOS
            [
                'user_id' => $artistas[0]->id ?? 4,
                'category_id' => $categoriaGastronomia->id ?? 8,
                'name' => 'Caja de Dulces Tradicionales Payaneses',
                'slug' => 'caja-dulces-tradicionales-payaneses',
                'description' => 'Selección de dulces tradicionales de Popayán: manjar blanco, cortados, panelitas y cocadas. Sabor auténtico de la ciudad blanca.',
                'short_description' => 'Dulces tradicionales de Popayán, sabor auténtico',
                'price' => 35000.00,
                'compare_price' => 45000.00,
                'cost_price' => 18000.00,
                'sku' => 'GAS-001',
                'barcode' => '789123456005',
                'stock_quantity' => 15,
                'low_stock_threshold' => 5,
                'track_quantity' => true,
                'is_visible' => true,
                'is_featured' => true,
                'is_digital' => false,
                'weight' => 1.2,
                'dimensions' => '{"length": 20, "width": 20, "height": 8}',
                'published_at' => Carbon::now()->subDays(2),
                'view_count' => 89
            ],
            [
                'user_id' => $artistas[1]->id ?? 5,
                'category_id' => $categoriaGastronomia->id ?? 8,
                'name' => 'Café Especial de Popayán - 500g',
                'slug' => 'cafe-especial-popayan-500g',
                'description' => 'Café especial tostado artesanalmente en Popayán. Granos seleccionados de la región del Cauca, con notas de chocolate y frutos rojos.',
                'short_description' => 'Café especial tostado artesanalmente en Popayán',
                'price' => 28000.00,
                'compare_price' => 35000.00,
                'cost_price' => 12000.00,
                'sku' => 'GAS-002',
                'barcode' => '789123456006',
                'stock_quantity' => 25,
                'low_stock_threshold' => 10,
                'track_quantity' => true,
                'is_visible' => true,
                'is_featured' => false,
                'is_digital' => false,
                'weight' => 0.55,
                'dimensions' => '{"length": 12, "width": 8, "height": 18}',
                'published_at' => Carbon::now()->subDays(1),
                'view_count' => 67
            ]
        ];

        $created = 0;
        foreach ($products as $product) {
            $existing = Product::where('slug', $product['slug'])->first();
            if (!$existing) {
                Product::create($product);
                $this->command->info("✅ Creado: {$product['name']} - $" . number_format($product['price'], 0, ',', '.'));
                $created++;
            } else {
                $this->command->info("⏭️  Ya existe: {$product['name']}");
            }
        }

        $this->command->info("🎉 Productos creados: {$created} nuevos de " . count($products));
        
        // Resumen por categoría
        $summary = Product::select('categories.name as category', DB::raw('count(*) as total'))
                         ->join('categories', 'products.category_id', '=', 'categories.id')
                         ->groupBy('categories.name')
                         ->get();
        
        $this->command->info("📈 Resumen por categoría:");
        foreach ($summary as $item) {
            $this->command->info("   - {$item->category}: {$item->total} productos");
        }
    }
}