<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'user_type', 'birth_date',
        'gender', 'phone', 'city', 'neighborhood', 'bio', 'profile_picture',
        'cover_picture', 'website', 'social_media', 'status', 'is_verified'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'social_media' => 'array',
        'birth_date' => 'date',
        'last_login_at' => 'datetime',
    ];

    // 📝 RELACIONES

    // Un usuario tiene muchos posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Un usuario organiza muchos eventos
    public function eventsOrganized()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    // Un usuario tiene una configuración
    public function settings()
    {
        return $this->hasOne(UserSetting::class);
    }

    // Un usuario tiene estadísticas
    public function statistics()
    {
        return $this->hasOne(UserStatistic::class);
    }

    // Un usuario hace muchos comentarios
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Un usuario da muchas reacciones
    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    // SEGUIDORES: usuarios que siguen a este usuario
    public function followers()
    {
        return $this->hasMany(Follow::class, 'following_id');
    }

    // SIGUIENDO: usuarios que este usuario sigue
    public function following()
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }

    // Un usuario guarda muchos items
    public function savedItems()
    {
        return $this->hasMany(SavedItem::class);
    }

    // Un usuario tiene muchos productos
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Un usuario hace muchas órdenes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Un usuario asiste a muchos eventos
    public function eventAttendances()
    {
        return $this->hasMany(EventAttendance::class);
    }

    // Un usuario tiene muchas notificaciones
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Un usuario tiene muchos logs de actividad
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // 🎭 MÉTODOS ÚTILES

    // Verificar si es artista
    public function isArtist()
    {
        return $this->user_type === 'artist';
    }

    // Verificar si es gestor cultural
    public function isCulturalManager()
    {
        return $this->user_type === 'cultural_manager';
    }

    // Verificar si es administrador
    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }
}