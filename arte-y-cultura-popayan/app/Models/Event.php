<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id', 'location_id', 'organizer_id', 'start_date', 'end_date',
        'price', 'max_capacity', 'available_slots', 'requires_rsvp',
        'event_type', 'event_status'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
        'requires_rsvp' => 'boolean',
    ];

    // 📝 RELACIONES

    // Un evento pertenece a un post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // Un evento tiene una ubicación
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    // Un evento es organizado por un usuario
    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    // Un evento tiene artes escénicas
    public function performingArts()
    {
        return $this->hasMany(PerformingArt::class);
    }

    // Un evento tiene muchas asistencias
    public function attendances()
    {
        return $this->hasMany(EventAttendance::class);
    }

    // Un evento tiene muchos asistentes a través de attendances
    public function attendees()
    {
        return $this->belongsToMany(User::class, 'event_attendances')
                    ->withPivot('status', 'guest_count', 'checked_in')
                    ->withTimestamps();
    }

    // 🎭 MÉTODOS ÚTILES

    // Verificar si el evento es gratuito
    public function isFree()
    {
        return $this->event_type === 'free' || $this->price == 0;
    }

    // Verificar si hay cupos disponibles
    public function hasAvailableSlots()
    {
        if (is_null($this->available_slots)) {
            return true;
        }
        return $this->available_slots > 0;
    }

    // Contar asistentes confirmados
    public function confirmedAttendeesCount()
    {
        return $this->attendances()->where('status', 'confirmed')->count();
    }

    // Verificar si un usuario está registrado en el evento
    public function isUserRegistered($userId)
    {
        return $this->attendances()->where('user_id', $userId)->exists();
    }

    // Obtener el estado del evento basado en fechas
    public function getCalculatedStatusAttribute()
    {
        $now = now();
        if ($this->start_date > $now) return 'scheduled';
        if ($this->end_date < $now) return 'completed';
        return 'ongoing';
    }

    // Scope para eventos próximos
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now())
                    ->where('event_status', 'scheduled');
    }

    // Scope para eventos en curso
    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->where('event_status', 'scheduled');
    }
}