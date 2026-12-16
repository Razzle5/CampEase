<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'payment_method',
        'payment_amount',
        'payment_proof',
        'payment_status',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    protected $casts = [
        'payment_amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            'Paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Waiting Verification' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'Unpaid' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
            'Refunded' => 'bg-purple-100 text-purple-800 border-purple-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}
