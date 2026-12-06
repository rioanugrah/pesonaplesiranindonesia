<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageHighlight extends Model
{
    use HasFactory;

    public $table = 'v3_package_highlights';

    protected $guarded = [];

    public function tourPackage()
    {
        return $this->belongsTo(\App\Models\v3\TourPackage::class);
    }
}
