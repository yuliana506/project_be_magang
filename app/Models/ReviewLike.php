<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewLike extends Model
{
    protected $fillable = [ 
        'monument_review_id',
        'user_id',
    ];

    public function review() {
        return $this->belongsTo(MonumentReview::class, 'monument_review_id');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
