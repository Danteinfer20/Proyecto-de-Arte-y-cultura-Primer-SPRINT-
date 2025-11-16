<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_number', 'total_amount', 'status', 
        'payment_method', 'shipping_address', 'contact_phone', 'notes'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    // 📝 RELACIONES

    // Una orden pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Una orden tiene muchos items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Una orden tiene muchos productos a través de items
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items')
                    ->withPivot('quantity', 'unit_price', 'subtotal')
                    ->withTimestamps();
    }

    // 🎭 MÉTODOS ÚTILES

    // Estados de orden disponibles
    public static function getStatuses()
    {
        return [
            'pending' => 'Pendiente',
            'confirmed' => 'Confirmada',
            'shipped' => 'Enviada',
            'delivered' => 'Entregada',
            'cancelled' => 'Cancelada'
        ];
    }

    // Obtener nombre del estado
    public function getStatusNameAttribute()
    {
        $statuses = self::getStatuses();
        return $statuses[$this->status] ?? $this->status;
    }

    // Verificar si la orden puede ser cancelada
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    // Verificar si la orden está completada
    public function isCompleted()
    {
        return $this->status === 'delivered';
    }

    // Calcular el total de items
    public function getItemsCountAttribute()
    {
        return $this->items()->sum('quantity');
    }

    // Generar número de orden único
    public static function generateOrderNumber()
    {
        $prefix = 'ORD';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        
        return $prefix . $date . $random;
    }

    // Scope para órdenes pendientes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope para órdenes recientes
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Actualizar total basado en items
    public function updateTotal()
    {
        $total = $this->items()->sum('subtotal');
        $this->update(['total_amount' => $total]);
    }

    // Agregar producto a la orden
    public function addProduct(Product $product, $quantity = 1)
    {
        $unitPrice = $product->current_price;
        $subtotal = $unitPrice * $quantity;

        return $this->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => $subtotal
        ]);
    }
}