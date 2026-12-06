<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class V3PackageSchedule extends Model
{
    use HasFactory;

    protected $table = 'v3_package_schedules';

    protected $fillable = [
        'v3_tour_package_id',
        'departure_date',
        'return_date',
        'quota_total',
        'quota_booked',
        'status',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'return_date' => 'date',
        'quota_total' => 'integer',
        'quota_booked' => 'integer',
    ];

    // Accessor sisa kuota tersedia
    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota_total - $this->quota_booked);
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(V3TourPackage::class, 'v3_tour_package_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(V3Booking::class, 'v3_package_schedule_id');
    }
}
