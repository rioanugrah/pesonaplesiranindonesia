<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class V3Destination extends Model
{
    use HasFactory;

    protected $table = 'v3_destinations';

    protected $fillable = [
        'name',
        'slug',
        'region',
        'description',
        'thumbnail_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi: Satu destinasi memiliki banyak paket wisata
    public function tourPackages(): HasMany
    {
        return $this->hasMany(V3TourPackage::class, 'v3_destination_id');
    }
}
