<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageSchedule extends Model
{
    use HasFactory;
    public $table = 'v3_package_schedules';

    protected $guarded = [];

    protected $casts = [
        'departure_date' => 'date',
        'return_date'    => 'date',
    ];

    public function tourPackage()
    {
        return $this->belongsTo(\App\Models\v3\TourPackage::class);
    }

    public function bookings()
    {
        return $this->hasMany(\App\Models\v3\Booking::class);
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota_total - $this->quota_booked);
    }

}
