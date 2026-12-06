<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class V3BookingPayment extends Model
{
    use HasFactory;

    protected $table = 'v3_booking_payments';

    protected $fillable = [
        'v3_booking_id',
        'payment_reference',
        'payment_method',
        'payment_type',
        'amount',
        'proof_image_url',
        'verified_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(V3Booking::class, 'v3_booking_id');
    }
}
