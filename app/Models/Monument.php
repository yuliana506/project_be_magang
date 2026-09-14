<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monument extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'origin_region',
        'history_description',
        'image_url',
        'latitude',
        'longitude',
        'average_rating',
        'total_likes',
        'total_comment'
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'average_rating' => 'float',
        'total_likes' => 'integer',
        'total_comment' => 'integer'

    ];

    public function reviews() {
        return $this->hasMany(MonumentReview::class);
    }
    public function events() {
        return $this->hasMany(Event::class);
    }
}
