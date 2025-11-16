<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id', 'user_id', 'parent_id', 'content', 
        'like_count', 'is_edited', 'status'
    ];

    protected $casts = [
        'is_edited' => 'boolean',
        'like_count' => 'integer',
    ];

    // 📝 RELACIONES

    // Un comentario pertenece a un post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // Un comentario pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un comentario puede tener un comentario padre
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // Un comentario puede tener muchas respuestas (hijos)
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->orderBy('created_at');
    }

    // 🎭 MÉTODOS ÚTILES

    // Verificar si es un comentario principal (sin padre)
    public function isTopLevel()
    {
        return is_null($this->parent_id);
    }

    // Verificar si tiene respuestas
    public function hasReplies()
    {
        return $this->replies()->exists();
    }

    // Contar todas las respuestas (incluyendo nested)
    public function getTotalRepliesCountAttribute()
    {
        $count = $this->replies()->count();
        
        foreach ($this->replies as $reply) {
            $count += $reply->total_replies_count;
        }
        
        return $count;
    }

    // Obtener todos los comentarios anidados
    public function getAllNestedReplies()
    {
        $replies = $this->replies;
        
        foreach ($replies as $reply) {
            $replies = $replies->merge($reply->getAllNestedReplies());
        }
        
        return $replies;
    }

    // Marcar como editado
    public function markAsEdited()
    {
        $this->update([
            'is_edited' => true,
            'updated_at' => now()
        ]);
    }

    // Scope para comentarios visibles
    public function scopeVisible($query)
    {
        return $query->where('status', 'visible');
    }

    // Scope para comentarios principales
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    // Incrementar contador de likes
    public function incrementLikes()
    {
        $this->increment('like_count');
    }

    // Decrementar contador de likes
    public function decrementLikes()
    {
        $this->decrement('like_count');
    }

    // Obtener tiempo relativo (ej: "hace 2 horas")
    public function getRelativeTimeAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}