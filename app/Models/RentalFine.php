<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalFine extends Model
{
    protected $fillable = [
        'fine_code',
        'order_type',
        'order_id',
        'order_code',
        'customer_name',
        'whatsapp_number',
        'item_summary',
        'late_days',
        'late_fee',
        'condition_status',
        'damage_fee',
        'total_fine',
        'reason',
        'notes',
        'status',
        'inspected_by',
        'paid_at',
    ];

    protected $casts = [
        'late_days' => 'integer',
        'late_fee' => 'decimal:2',
        'damage_fee' => 'decimal:2',
        'total_fine' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }
}
