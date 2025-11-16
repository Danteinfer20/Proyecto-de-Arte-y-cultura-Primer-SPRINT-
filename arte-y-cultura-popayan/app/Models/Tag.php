<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'tag_type', 'usage_count'
    ];

    // 📝 RELACIONES

    // Un tag pertenece a muchos posts (relación muchos a muchos)
    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_tags');
    }

    // 🎭 MÉTODOS ÚTILES

    // Tipos de tags disponibles
    public static function getTagTypes()
    {
        return [
            'art' => 'Arte',
            'place' => 'Lugar',
            'technique' => 'Técnica',
            'era' => 'Época',
            'general' => 'General'
        ];
    }

    // Obtener el nombre del tipo de tag
    public function getTagTypeNameAttribute()
    {
        $types = self::getTagTypes();
        return $types[$this->tag_type] ?? $this->tag_type;
    }

    // Incrementar contador de uso
    public function incrementUsage()
    {
        $this->increment('usage_count');
    }

    // Decrementar contador de uso
    public function decrementUsage()
    {
        $this->decrement('usage_count');
    }

    // Scope para tags populares
    public function scopePopular($query, $limit = 10)
    {
        return $query->orderBy('usage_count', 'desc')->limit($limit);
    }

    // Scope por tipo de tag
    public function scopeByType($query, $type)
    {
        return $query->where('tag_type', $type);
    }

    // Obtener tags relacionados (mismo tipo)
    public function relatedTags($limit = 5)
    {
        return self::where('tag_type', $this->tag_type)
                  ->where('id', '!=', $this->id)
                  ->popular($limit)
                  ->get();
    }

    // Verificar si es de tipo arte
    public function isArtTag()
    {
        return $this->tag_type === 'art';
    }

    // Verificar si es de tipo lugar
    public function isPlaceTag()
    {
        return $this->tag_type === 'place';
    }

    // Obtener posts populares con este tag
    public function popularPosts($limit = 5)
    {
        return $this->posts()
                   ->published()
                   ->orderBy('view_count', 'desc')
                   ->limit($limit)
                   ->get();
    }
}