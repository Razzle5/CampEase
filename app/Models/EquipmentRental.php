<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentRental extends Model
{
    protected $fillable = [
        'rental_code',
        'user_id',
        'booking_id',
        'zone_code',
        'zone_price_per_night',
        'guest_count',
        'guest_fee_per_person',
        'duration_nights',
        'customer_name',
        'whatsapp_number',
        'pickup_date',
        'return_date',
        'pickup_method',
        'delivery_fee',
        'items',
        'equipment_subtotal',
        'zone_total',
        'grand_total',
        'payment_method',
        'midtrans_order_id',
        'midtrans_snap_token',
        'midtrans_transaction_status',
        'midtrans_payment_type',
        'paid_at',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
        'pickup_date' => 'date',
        'return_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
