<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class V3TourPackage extends Model
{
    use HasFactory;

    protected $table = 'v3_tour_packages';

    protected $fillable = [
        'v3_destination_id',
        'code',
        'title',
        'slug',
        'subtitle',
        'trip_type',
        'badge_label',
        'is_popular',
        'duration_text',
        'duration_days',
        'meeting_point',
        'transport_info',
        'original_price',
        'price',
        'price_unit',
        'min_pax',
        'max_quota',
        'schedule_note',
        'rating_avg',
        'review_count',
        'cover_image_url',
        'status',
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'duration_days' => 'integer',
        'original_price' => 'decimal:2',
        'price' => 'decimal:2',
        'min_pax' => 'integer',
        'max_quota' => 'integer',
        'rating_avg' => 'decimal:2',
        'review_count' => 'integer',
    ];

    // Relasi ke Destinasi Utama
    public function destination(): BelongsTo
    {
        return $this->belongsTo(V3Destination::class, 'v3_destination_id');
    }

    // Relasi ke Spot Destinasi Unggulan (diurutkan berdasarkan sort_order)
    public function highlights(): HasMany
    {
        return $this->hasMany(V3PackageHighlight::class, 'v3_tour_package_id')
            ->orderBy('sort_order');
    }

    // Relasi ke Semua Fasilitas
    public function facilities(): HasMany
    {
        return $this->hasMany(V3PackageFacility::class, 'v3_tour_package_id')
            ->orderBy('sort_order');
    }

    // Relasi Khusus Fasilitas Include
    public function includes(): HasMany
    {
        return $this->hasMany(V3PackageFacility::class, 'v3_tour_package_id')
            ->where('type', 'include')
            ->orderBy('sort_order');
    }

    // Relasi Khusus Fasilitas Exclude
    public function excludes(): HasMany
    {
        return $this->hasMany(V3PackageFacility::class, 'v3_tour_package_id')
            ->where('type', 'exclude')
            ->orderBy('sort_order');
    }

    // Relasi ke Rundown / Itinerary
    public function itineraries(): HasMany
    {
        return $this->hasMany(V3PackageItinerary::class, 'v3_tour_package_id')
            ->orderBy('day_number')
            ->orderBy('sort_order');
    }

    // Relasi ke Jadwal Keberangkatan
    public function schedules(): HasMany
    {
        return $this->hasMany(V3PackageSchedule::class, 'v3_tour_package_id')
            ->orderBy('departure_date');
    }

    // Relasi ke Data Pemesanan
    public function bookings(): HasMany
    {
        return $this->hasMany(V3Booking::class, 'v3_tour_package_id');
    }

    public function tourPackageSchedules(): HasMany
    {
        return $this->hasMany(V3PackageSchedule::class, 'v3_tour_package_id');
    }
}
