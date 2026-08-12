<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'monument_id',
        'title',
        'banner_image',
        'location_name',
        'latitude',
        'longitude',
        'start_date',
        'end_date',
        'description',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',

    ];

    public function monument(){
        return $this->belongsTo(Monument::class);
    }
}
