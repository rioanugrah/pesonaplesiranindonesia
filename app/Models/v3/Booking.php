<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    public $table = 'v3_bookings';

    protected $casts = [
        'departure_date' => 'date',
        'unit_price'     => 'decimal:2',
        'total_amount'   => 'decimal:2',
        'paid_amount'    => 'decimal:2',
    ];

    public function tourPackage()
    {
        return $this->belongsTo(\App\Models\v3\TourPackage::class);
    }

    public function schedule()
    {
        return $this->belongsTo(\App\Models\v3\PackageSchedule::class, 'package_schedule_id');
    }

    public function payments()
    {
        return $this->hasMany(\App\Models\v3\BookingPayment::class);
    }
}
