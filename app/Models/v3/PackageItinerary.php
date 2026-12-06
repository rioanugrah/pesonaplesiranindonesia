<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageItinerary extends Model
{
    use HasFactory;

    public $table = 'v3_package_itineraries';
    public $timestamps = false;
    
    protected $guarded = [];

    public function tourPackage()
    {
        return $this->belongsTo(\App\Models\v3\TourPackage::class);
    }
}
