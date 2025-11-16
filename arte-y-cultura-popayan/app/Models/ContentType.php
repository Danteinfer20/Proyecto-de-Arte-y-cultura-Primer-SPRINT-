<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentType extends Model
{
    use HasFactory;

    // Especificar la tabla explícitamente
    protected $table = 'content_types';

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'name', 
        'slug', 
        'icon', 
        'description', 
        'is_active'
    ];

    // Casts
    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Desactivar timestamps si no los necesitas
    public $timestamps = true;
}