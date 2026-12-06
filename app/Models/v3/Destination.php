<?php

namespace App\Models\v3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;
    public $table = 'v3_destinations';

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tourPackages()
    {
        return $this->hasMany(\App\Models\v3\TourPackage::class);
    }

}
