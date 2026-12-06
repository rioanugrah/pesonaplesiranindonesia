<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class V3PackageFacility extends Model
{
    use HasFactory;

    protected $table = 'v3_package_facilities';
    public $timestamps = false; // Sesuai migration tidak ada timestamps

    protected $fillable = [
        'v3_tour_package_id',
        'type',
        'description',
        'sort_order',
    ];

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(V3TourPackage::class, 'v3_tour_package_id');
    }
}
