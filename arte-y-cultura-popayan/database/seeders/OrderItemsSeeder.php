<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class OrderItemsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando items para órdenes...');

        $orders = Order::all();
        $products = Product::all();

        if ($orders->isEmpty() || $products->isEmpty()) {
            $this->command->error('❌ Se necesitan órdenes y productos.');
            return;
        }

        $created = 0;

        foreach ($orders as $order) {
            // Determinar cuántos items tendrá esta orden (1-6 productos)
            $itemCount = rand(1, min(6, $products->count()));
            
            // Mezclar productos y tomar una muestra única
            $orderProducts = $products->shuffle()->take($itemCount);
            
            foreach ($orderProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price ?? rand(10000, 100000); // Precio del producto o aleatorio
                $totalPrice = $quantity * $unitPrice;
                
                DB::table('order_items')->insert([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_description' => $product->description,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'product_attributes' => $this->generateProductAttributes($product),
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at
                ]);
                $created++;
            }
            
            $this->command->info("   ✅ Orden #{$order->id}: {$orderProducts->count()} items");
        }

        $this->command->info("🎉 Total items de orden creados: {$created}");
        $this->showStatistics();
    }

    private function generateProductAttributes($product)
    {
        $attributes = [
            'color' => ['Rojo', 'Azul', 'Verde', 'Negro', 'Blanco', 'Madera Natural'][rand(0, 5)],
            'size' => ['S', 'M', 'L', 'XL', 'Único'][rand(0, 4)],
            'material' => ['Cerámica', 'Madera', 'Textil', 'Metal', 'Arcilla', 'Piedra'][rand(0, 5)],
            'artisan' => ['Artesano Local', 'Comunidad Indígena', 'Taller Familiar', 'Cooperativa'][rand(0, 3)],
            'origin' => 'Popayán, Colombia',
            'handmade' => true,
            'quality' => ['Alta', 'Media', 'Premium'][rand(0, 2)]
        ];

        return json_encode($attributes);
    }

    private function showStatistics()
    {
        $this->command->info("\n📈 ESTADÍSTICAS DE ITEMS DE ORDEN:");
        
        $totalItems = DB::table('order_items')->count();
        $this->command->info("   - Total items: {$totalItems}");
        
        // Estadísticas por orden
        $orderStats = DB::table('order_items')
            ->groupBy('order_id')
            ->selectRaw('order_id, COUNT(*) as item_count, SUM(total_price) as order_total')
            ->orderBy('item_count', 'DESC')
            ->limit(5)
            ->get();
            
        $this->command->info("   - Órdenes con más items:");
        foreach ($orderStats as $order) {
            $this->command->info("     • Orden #{$order->order_id}: {$order->item_count} items - $" . number_format($order->order_total));
        }
        
        // Productos más vendidos
        $popularProducts = DB::table('order_items')
            ->groupBy('product_id', 'product_name')
            ->selectRaw('product_name, SUM(quantity) as total_sold, SUM(total_price) as total_revenue')
            ->orderBy('total_sold', 'DESC')
            ->limit(5)
            ->get();
            
        $this->command->info("   - Productos más vendidos:");
        foreach ($popularProducts as $product) {
            $this->command->info("     • {$product->product_name}: {$product->total_sold} unidades - $" . number_format($product->total_revenue));
        }
        
        // Ingreso total
        $totalRevenue = DB::table('order_items')->sum('total_price');
        $this->command->info("   - Ingreso total: $" . number_format($totalRevenue));
        
        // Cantidad total vendida
        $totalQuantity = DB::table('order_items')->sum('quantity');
        $this->command->info("   - Unidades vendidas: {$totalQuantity}");
        
        // Valor promedio por item
        $avgPrice = DB::table('order_items')->avg('unit_price');
        $this->command->info("   - Precio promedio por item: $" . number_format($avgPrice, 2));
    }
}
