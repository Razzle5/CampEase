<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Accommodation extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'category_id',
        'name',
        'slug',
        'description',
        'capacity',
        'price_per_night',
        'stock',
        'main_image',
        'rules',
        'check_in_time',
        'check_out_time',
        'status',
    ];

    protected $casts = [
        'price_per_night' => 'decimal:2',
        'capacity' => 'integer',
        'stock' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name) . '-' . Str::random(5);
            }
        });
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AccommodationCategory::class, 'category_id');
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'accommodation_facilities');
    }

    public function images(): HasMany
    {
        return $this->hasMany(AccommodationImage::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(Review::class, Booking::class);
    }

    public function getAverageRatingAttribute(): float
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? round((float)$avg, 1) : 5.0;
    }

    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    /**
     * Check if accommodation has available stock for the given date range.
     */
    public function isAvailable(string $checkIn, string $checkOut, ?int $excludeBookingId = null): bool
    {
        if ($this->status !== 'available') {
            return false;
        }

        $query = $this->bookings()
            ->whereNotIn('booking_status', ['Cancelled', 'Rejected'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in', '<', $checkOut)
                  ->where('check_out', '>', $checkIn);
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        $activeBookingsCount = $query->count();

        return $activeBookingsCount < $this->stock;
    }

    /**
     * Get remaining available units for date range.
     */
    public function availableUnits(string $checkIn, string $checkOut, ?int $excludeBookingId = null): int
    {
        if ($this->status !== 'available') {
            return 0;
        }

        $query = $this->bookings()
            ->whereNotIn('booking_status', ['Cancelled', 'Rejected'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in', '<', $checkOut)
                  ->where('check_out', '>', $checkIn);
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        $booked = $query->count();

        return max(0, $this->stock - $booked);
    }
}
