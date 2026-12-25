<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'code',
        'slug',
        'name',
        'category',
        'specs',
        'price_per_day',
        'total_stock',
        'rented_stock',
        'damaged_stock',
        'damage_notes',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'total_stock' => 'integer',
        'rented_stock' => 'integer',
        'damaged_stock' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Units ready for rent after subtracting rented and damaged units.
     */
    public function getReadyStockAttribute(): int
    {
        return max(0, $this->total_stock - $this->rented_stock - $this->damaged_stock);
    }
}
