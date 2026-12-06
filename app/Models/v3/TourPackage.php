<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    use HasFactory;
    public $table = 'v3_tour_packages';

    protected $guarded = [];

    protected $casts = [
        'is_popular'     => 'boolean',
        'original_price' => 'decimal:2',
        'price'          => 'decimal:2',
        'rating_avg'     => 'decimal:2',
    ];

    public function destination()
    {
        return $this->belongsTo(\App\Models\v3\Destination::class);
    }

    public function highlights()
    {
        return $this->hasMany(\App\Models\v3\PackageHighlight::class)->orderBy('sort_order');
    }

    public function facilities()
    {
        return $this->hasMany(\App\Models\v3\PackageFacility::class)->orderBy('sort_order');
    }

    public function includes()
    {
        return $this->hasMany(\App\Models\v3\PackageFacility::class)
            ->where('type', 'include')
            ->orderBy('sort_order');
    }

    public function excludes()
    {
        return $this->hasMany(\App\Models\v3\PackageFacility::class)
            ->where('type', 'exclude')
            ->orderBy('sort_order');
    }

    public function itineraries()
    {
        return $this->hasMany(\App\Models\v3\PackageItinerary::class)
            ->orderBy('day_number')
            ->orderBy('sort_order');
    }

    public function schedules()
    {
        return $this->hasMany(\App\Models\v3\PackageSchedule::class)->orderBy('departure_date');
    }

    public function bookings()
    {
        return $this->hasMany(\App\Models\v3\Booking::class);
    }

    // Accessor persentase diskon otomatis
    public function getDiscountPercentageAttribute()
    {
        if ($this->original_price <= $this->price || $this->original_price <= 0) {
            return 0;
        }
        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }
}
