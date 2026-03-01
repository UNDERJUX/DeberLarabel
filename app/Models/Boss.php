<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boss extends Model
{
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
