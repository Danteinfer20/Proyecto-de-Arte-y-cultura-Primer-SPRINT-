<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'icon', 'color', 'slug', 
        'is_active', 'sort_order', 'parent_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // 📝 RELACIONES

    // Una categoría puede tener muchas subcategorías (hijos)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Una categoría pertenece a una categoría padre
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Una categoría tiene muchos posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Una categoría tiene muchos productos
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // 🎭 MÉTODOS ÚTILES

    // Obtener todas las categorías activas
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Obtener categorías principales (sin padre)
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    // Obtener categorías con sus hijos
    public function scopeWithChildren($query)
    {
        return $query->with('children');
    }

    // Verificar si tiene subcategorías
    public function hasChildren()
    {
        return $this->children()->exists();
    }

    // Obtener la ruta completa de la categoría
    public function getFullPathAttribute()
    {
        $path = [];
        $category = $this;
        
        while ($category) {
            $path[] = $category->name;
            $category = $category->parent;
        }
        
        return implode(' > ', array_reverse($path));
    }

    // Contar posts en esta categoría y sus subcategorías
    public function getTotalPostsCountAttribute()
    {
        $categoryIds = $this->getAllDescendantIds();
        $categoryIds[] = $this->id;
        
        return Post::whereIn('category_id', $categoryIds)->count();
    }

    // Obtener todos los IDs de categorías descendientes
    public function getAllDescendantIds()
    {
        $ids = [];
        
        foreach ($this->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->getAllDescendantIds());
        }
        
        return $ids;
    }
}