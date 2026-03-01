<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Boss
 * 
 * Representa un jefe enemigo en el catálogo de Dark Souls.
 * Proporciona una capa ORM para interactuar con la tabla 'bosses'.
 */
class Boss extends Model
{
    protected $table = 'bosses';

    protected $fillable = [
        'name',
        'description',
        'enemy_type',
        'health_points',
        'difficulty',
        'location',
        'soul_reward',
        'weakness',
        'image_url',
    ];
}
