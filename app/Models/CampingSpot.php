<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampingSpot extends Model
{
    protected $fillable = [
        'area_code',
        'area_name',
        'area_subtitle',
        'code',
        'price_per_night',
        'status',
        'current_guest_name',
        'notes',
        'pos_x',
        'pos_y',
    ];

    protected $casts = [
        'price_per_night' => 'decimal:2',
        'pos_x' => 'decimal:2',
        'pos_y' => 'decimal:2',
    ];
}
