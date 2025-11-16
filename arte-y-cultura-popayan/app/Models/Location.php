<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'address', 'neighborhood', 'city', 'latitude', 'longitude',
        'location_type', 'phone', 'opening_hours', 'description', 'photo',
        'website', 'capacity', 'is_accessible'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_accessible' => 'boolean',
    ];

    // 📝 RELACIONES

    // Una ubicación tiene muchos eventos
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    // 🎭 MÉTODOS ÚTILES

    // Obtener coordenadas como array
    public function getCoordinatesAttribute()
    {
        return [
            'lat' => $this->latitude,
            'lng' => $this->longitude
        ];
    }

    // Verificar si tiene coordenadas
    public function hasCoordinates()
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    // Obtener dirección completa
    public function getFullAddressAttribute()
    {
        $parts = [
            $this->address,
            $this->neighborhood,
            $this->city
        ];
        
        return implode(', ', array_filter($parts));
    }

    // Scope para ubicaciones en Popayán
    public function scopeInPopayan($query)
    {
        return $query->where('city', 'Popayán');
    }

    // Scope por tipo de ubicación
    public function scopeByType($query, $type)
    {
        return $query->where('location_type', $type);
    }

    // Scope para ubicaciones accesibles
    public function scopeAccessible($query)
    {
        return $query->where('is_accessible', true);
    }

    // Obtener ubicaciones cercanas
    public function scopeNearby($query, $latitude, $longitude, $radiusKm = 10)
    {
        return $query->select('*')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$latitude, $longitude, $latitude]
            )
            ->havingRaw('distance < ?', [$radiusKm])
            ->orderBy('distance');
    }

    // Tipos de ubicación disponibles
    public static function getLocationTypes()
    {
        return [
            'museum' => 'Museo',
            'theater' => 'Teatro',
            'gallery' => 'Galería',
            'street' => 'Calle',
            'park' => 'Parque',
            'cultural_center' => 'Centro Cultural',
            'auditorium' => 'Auditorio',
            'library' => 'Biblioteca'
        ];
    }

    // Obtener el nombre del tipo de ubicación
    public function getLocationTypeNameAttribute()
    {
        $types = self::getLocationTypes();
        return $types[$this->location_type] ?? $this->location_type;
    }
}