<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class V3Booking extends Model
{
    use HasFactory;

    protected $table = 'v3_bookings';

    public function getRouteKeyName()
    {
        return 'booking_code';
    }

    protected $fillable = [
        'booking_code',
        'v3_tour_package_id',
        'v3_package_schedule_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'pax_count',
        'departure_date',
        'unit_price',
        'total_amount',
        'paid_amount',
        'payment_status',
        'booking_status',
        'special_notes',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(V3TourPackage::class, 'v3_tour_package_id');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(V3PackageSchedule::class, 'v3_package_schedule_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(V3BookingPayment::class, 'v3_booking_id');
    }

    public function paymentTripay(): BelongsTo
    {
        return $this->belongsTo(V3BookingPayment::class, 'v3_package_schedule_id');
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(
            0,
            (float) $this->total_amount -
            (float) $this->paid_amount
        );
    }
}
