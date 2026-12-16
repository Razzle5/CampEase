<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'accommodation_id',
        'booking_code',
        'check_in',
        'check_out',
        'guest_count',
        'total_price',
        'booking_status',
        'notes',
        'check_in_at',
        'check_out_at',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'total_price' => 'decimal:2',
        'guest_count' => 'integer',
    ];

    public static function generateCode(): string
    {
        do {
            $code = 'CE-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function accommodation(): BelongsTo
    {
        return $this->belongsTo(Accommodation::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function extensionRequests(): HasMany
    {
        return $this->hasMany(ExtensionRequest::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function getNightsCountAttribute(): int
    {
        $checkIn = Carbon::parse($this->check_in);
        $checkOut = Carbon::parse($this->check_out);
        $diff = $checkIn->diffInDays($checkOut);
        return $diff > 0 ? (int)$diff : 1;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->booking_status) {
            'Confirmed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Checked In' => 'bg-blue-100 text-blue-800 border-blue-200',
            'Checked Out' => 'bg-gray-100 text-gray-800 border-gray-200',
            'Menunggu Pembayaran' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Menunggu Verifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'Cancelled' => 'bg-red-100 text-red-800 border-red-200',
            'Rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        };
    }
}
