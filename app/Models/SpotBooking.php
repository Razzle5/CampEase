<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpotBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'area_code',
        'spot_code',
        'check_in',
        'check_out',
        'duration_nights',
        'customer_name',
        'whatsapp_number',
        'guest_count',
        'spot_price_per_night',
        'guest_fee_per_person',
        'total_price',
        'payment_method',
        'midtrans_order_id',
        'midtrans_snap_token',
        'midtrans_transaction_status',
        'midtrans_payment_type',
        'paid_at',
        'confirmation_sent_at',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'duration_nights' => 'integer',
        'guest_count' => 'integer',
        'spot_price_per_night' => 'decimal:2',
        'guest_fee_per_person' => 'decimal:2',
        'total_price' => 'decimal:2',
        'paid_at' => 'datetime',
        'confirmation_sent_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
