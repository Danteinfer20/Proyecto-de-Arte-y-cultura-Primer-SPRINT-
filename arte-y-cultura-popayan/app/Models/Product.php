<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'name', 'description', 'price', 'sale_price',
        'stock_quantity', 'product_type', 'dimensions', 'materials', 'weight_kg',
        'main_image', 'status', 'is_featured', 'sales_count'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'weight_kg' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    // 📝 RELACIONES

    // Un producto pertenece a un usuario (artista/comerciante)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un producto pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un producto tiene muchas imágenes
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Un producto aparece en muchos items de orden
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Un producto tiene muchas órdenes a través de order_items
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
                    ->withPivot('quantity', 'unit_price', 'subtotal')
                    ->withTimestamps();
    }

    // 🎭 MÉTODOS ÚTILES

    // Obtener el precio actual (considerando descuento)
    public function getCurrentPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    // Verificar si está en oferta
    public function getIsOnSaleAttribute()
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    // Calcular el porcentaje de descuento
    public function getDiscountPercentageAttribute()
    {
        if (!$this->is_on_sale) return 0;
        
        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    // Verificar si está disponible
    public function isAvailable()
    {
        return $this->status === 'available' && $this->stock_quantity > 0;
    }

    // Verificar si es producto físico
    public function isPhysical()
    {
        return $this->product_type === 'physical';
    }

    // Verificar si es artesanía
    public function isHandicraft()
    {
        return $this->product_type === 'handicraft';
    }

    // Obtener la imagen principal
    public function getMainImageUrlAttribute()
    {
        if ($this->main_image) {
            return asset('storage/' . $this->main_image);
        }
        
        $primaryImage = $this->images()->where('is_primary', true)->first();
        if ($primaryImage) {
            return asset('storage/' . $primaryImage->image_path);
        }
        
        // Imagen por defecto
        return asset('images/default-product.jpg');
    }

    // Scope para productos disponibles
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('stock_quantity', '>', 0);
    }

    // Scope para productos destacados
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope para productos en oferta
    public function scopeOnSale($query)
    {
        return $query->whereNotNull('sale_price')
                    ->whereColumn('sale_price', '<', 'price');
    }

    // Disminuir stock
    public function decreaseStock($quantity)
    {
        $this->decrement('stock_quantity', $quantity);
        
        if ($this->stock_quantity <= 0) {
            $this->update(['status' => 'sold_out']);
        }
    }

    // Aumentar stock
    public function increaseStock($quantity)
    {
        $this->increment('stock_quantity', $quantity);
        
        if ($this->stock_quantity > 0 && $this->status === 'sold_out') {
            $this->update(['status' => 'available']);
        }
    }
}