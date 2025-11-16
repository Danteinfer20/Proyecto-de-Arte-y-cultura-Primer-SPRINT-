<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'content_type_id', 'title', 'slug', 'excerpt',
        'content', 'status', 'is_featured', 'view_count', 'share_count',
        'allow_comments', 'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
    ];

    // 📝 RELACIONES

    // Un post pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un post pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un post pertenece a un tipo de contenido
    public function contentType()
    {
        return $this->belongsTo(ContentType::class);
    }

    // Un post puede tener un evento asociado
    public function event()
    {
        return $this->hasOne(Event::class);
    }

    // Un post tiene muchos medios (imágenes, videos)
    public function media()
    {
        return $this->hasMany(PostMedia::class);
    }

    // Un post tiene muchos tags (relación muchos a muchos)
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tags');
    }

    // Un post tiene muchos comentarios
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Un post tiene muchas reacciones
    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    // Un post puede ser guardado por muchos usuarios
    public function savedByUsers()
    {
        return $this->hasMany(SavedItem::class);
    }

    // 🎭 MÉTODOS ÚTILES

    // Obtener la imagen principal (cover)
    public function getCoverImageAttribute()
    {
        return $this->media->where('is_cover', true)->first();
    }

    // Verificar si está publicado
    public function isPublished()
    {
        return $this->status === 'published';
    }

    // Contar reacciones por tipo
    public function reactionCount($type = null)
    {
        if ($type) {
            return $this->reactions()->where('reaction_type', $type)->count();
        }
        return $this->reactions()->count();
    }

    // Obtener comentarios principales (sin padres)
    public function topLevelComments()
    {
        return $this->comments()->whereNull('parent_id');
    }

    // Scope para posts publicados
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope para posts destacados
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}