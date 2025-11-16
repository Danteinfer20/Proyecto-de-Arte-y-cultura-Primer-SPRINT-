<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class OrdersSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando órdenes de compra...');

        // Obtener datos existentes
        $customers = User::where('user_type', 'customer')->get();
        $products = Product::where('is_visible', true)->get();
        
        $orders = [];
        $orderItems = [];
        
        $statuses = ['pending', 'confirmed', 'shipped', 'delivered'];
        $paymentMethods = ['credit_card', 'debit_card', 'cash', 'bank_transfer'];
        $paymentStatuses = ['pending', 'paid', 'failed'];

        // Crear 8-12 órdenes realistas
        $orderCount = rand(8, 12);
        
        for ($i = 0; $i < $orderCount; $i++) {
            $customer = $customers->random();
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            
            // Calcular fechas realistas
            $createdAt = Carbon::now()->subDays(rand(1, 30));
            $status = $statuses[array_rand($statuses)];
            
            // Determinar fechas basadas en el estado
            $paidAt = $status !== 'pending' ? $createdAt->copy()->addHours(rand(1, 24)) : null;
            $shippedAt = in_array($status, ['shipped', 'delivered']) ? $paidAt->copy()->addDays(rand(1, 3)) : null;
            $deliveredAt = $status === 'delivered' ? $shippedAt->copy()->addDays(rand(2, 5)) : null;
            
            // Crear items de orden
            $orderProducts = $products->random(rand(1, 3));
            $subtotal = 0;
            $orderItemsData = [];
            
            foreach ($orderProducts as $product) {
                $quantity = rand(1, 2);
                $unitPrice = $product->price;
                $totalPrice = $unitPrice * $quantity;
                $subtotal += $totalPrice;
                
                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_description' => $product->short_description,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'product_attributes' => json_encode([
                        'weight' => $product->weight,
                        'dimensions' => $product->dimensions
                    ])
                ];
            }
            
            // Calcular montos
            $taxAmount = $subtotal * 0.19; // 19% IVA
            $shippingAmount = $subtotal > 100000 ? 0 : 15000; // Envío gratis sobre $100,000
            $discountAmount = $subtotal > 50000 ? $subtotal * 0.1 : 0; // 10% descuento sobre $50,000
            $totalAmount = $subtotal + $taxAmount + $shippingAmount - $discountAmount;
            
            // Crear orden
            $order = [
                'user_id' => $customer->id,
                'order_number' => $orderNumber,
                'status' => $status,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_amount' => $shippingAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'payment_status' => $paymentStatuses[array_rand($paymentStatuses)],
                'transaction_id' => 'TXN-' . strtoupper(uniqid()),
                'shipping_address' => json_encode($this->getShippingAddress($customer->name)),
                'billing_address' => json_encode($this->getBillingAddress($customer->name)),
                'customer_notes' => $this->getCustomerNotes(),
                'admin_notes' => $status === 'delivered' ? 'Entregado satisfactoriamente' : null,
                'paid_at' => $paidAt,
                'shipped_at' => $shippedAt,
                'delivered_at' => $deliveredAt,
                'created_at' => $createdAt,
                'updated_at' => $deliveredAt ?? $shippedAt ?? $paidAt ?? $createdAt->copy()->addHours(2)
            ];
            
            $orders[] = $order;
            $orderItems[$orderNumber] = $orderItemsData;
        }

        $createdOrders = 0;
        $createdItems = 0;
        
        foreach ($orders as $orderData) {
            try {
                // Crear orden
                $order = Order::create($orderData);
                $createdOrders++;
                
                // Crear items de la orden
                foreach ($orderItems[$orderData['order_number']] as $itemData) {
                    $itemData['order_id'] = $order->id;
                    OrderItem::create($itemData);
                    $createdItems++;
                }
                
                $this->command->info("✅ Orden creada: {$orderData['order_number']} - $" . number_format($orderData['total_amount'], 0, ',', '.'));
                
            } catch (Exception $e) {
                $this->command->error("❌ Error creando orden: " . $e->getMessage());
            }
        }

        $this->command->info("🎉 Órdenes creadas: {$createdOrders} órdenes con {$createdItems} items");
        
        // Resumen completo
        $this->showOrderSummary();
    }
    
    private function getShippingAddress($customerName)
    {
        $addresses = [
            [
                'name' => $customerName,
                'street' => 'Calle 5 #10-25',
                'neighborhood' => 'Centro',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'zip_code' => '190001',
                'phone' => '602 123 4567'
            ],
            [
                'name' => $customerName,
                'street' => 'Carrera 9 #20-45',
                'neighborhood' => 'Bolívar',
                'city' => 'Popayán', 
                'state' => 'Cauca',
                'zip_code' => '190002',
                'phone' => '602 234 5678'
            ],
            [
                'name' => $customerName,
                'street' => 'Calle 8N #15-30',
                'neighborhood' => 'Alto Bosque',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'zip_code' => '190003',
                'phone' => '602 345 6789'
            ]
        ];
        
        return $addresses[array_rand($addresses)];
    }
    
    private function getBillingAddress($customerName)
    {
        $address = $this->getShippingAddress($customerName);
        // Para billing, a veces es diferente
        if (rand(0, 1)) {
            $address['street'] = 'Carrera 6 #12-34';
            $address['neighborhood'] = 'Centro Histórico';
        }
        return $address;
    }
    
    private function getCustomerNotes()
    {
        $notes = [
            null,
            "Entregar en horario de oficina",
            "Llamar antes de entregar",
            "Regalo para cumpleaños, por favor incluir nota",
            "Entregar en portería",
            "Producto frágil, manejar con cuidado"
        ];
        return $notes[array_rand($notes)];
    }
    
    private function showOrderSummary()
    {
        $this->command->info("📊 RESUMEN COMPLETO DE ÓRDENES:");
        
        // Resumen por estado
        $statusSummary = Order::select('status', DB::raw('count(*) as total'))
                             ->groupBy('status')
                             ->get();
        
        $this->command->info("📈 Estados de órdenes:");
        foreach ($statusSummary as $item) {
            $this->command->info("   - {$item->status}: {$item->total} órdenes");
        }
        
        // Resumen de ventas
        $salesSummary = Order::selectRaw('COUNT(*) as total_orders, SUM(total_amount) as total_sales')
                            ->first();
        
        $this->command->info("💰 Ventas totales:");
        $this->command->info("   - Total órdenes: {$salesSummary->total_orders}");
        $this->command->info("   - Ventas totales: $" . number_format($salesSummary->total_sales, 0, ',', '.'));
        
        // Productos más vendidos
        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_sold'))
                               ->groupBy('product_name')
                               ->orderByDesc('total_sold')
                               ->limit(3)
                               ->get();
        
        $this->command->info("🏆 Productos más vendidos:");
        foreach ($topProducts as $product) {
            $this->command->info("   - {$product->product_name}: {$product->total_sold} unidades");
        }
    }
}