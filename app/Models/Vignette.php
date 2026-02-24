<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vignette extends Model
{
    use HasFactory;
    protected $fillable = [
        'vehicle_id',
        'type',
        'category',
        'region',
        'year',
        'valid_from',
        'valid_to',

    ];
    


    function vehicles()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
