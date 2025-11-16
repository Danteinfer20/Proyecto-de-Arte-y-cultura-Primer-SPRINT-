<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'quantity', 'unit_price', 'subtotal'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer',
    ];

    // 📝 RELACIONES

    // Un item pertenece a una orden
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Un item pertenece a un producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 🎭 MÉTODOS ÚTILES

    // Calcular subtotal automáticamente
    public function calculateSubtotal()
    {
        return $this->quantity * $this->unit_price;
    }

    // Actualizar subtotal
    public function updateSubtotal()
    {
        $this->update(['subtotal' => $this->calculateSubtotal()]);
    }

    // Obtener nombre del producto
    public function getProductNameAttribute()
    {
        return $this->product->name ?? 'Producto no disponible';
    }

    // Verificar si el producto está disponible
    public function isProductAvailable()
    {
        return $this->product && $this->product->isAvailable();
    }

    // Obtener imagen del producto
    public function getProductImageAttribute()
    {
        return $this->product->main_image_url ?? null;
    }

    // Incrementar cantidad
    public function incrementQuantity($amount = 1)
    {
        $this->increment('quantity', $amount);
        $this->updateSubtotal();
        $this->order->updateTotal();
    }

    // Decrementar cantidad
    public function decrementQuantity($amount = 1)
    {
        $this->decrement('quantity', $amount);
        $this->updateSubtotal();
        $this->order->updateTotal();
    }

    // Actualizar precio unitario
    public function updateUnitPrice($newPrice)
    {
        $this->update([
            'unit_price' => $newPrice,
            'subtotal' => $newPrice * $this->quantity
        ]);
        $this->order->updateTotal();
    }
}