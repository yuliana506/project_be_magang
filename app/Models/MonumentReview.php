<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonumentReview extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected$fillable = [
        'user_id',
        'monument_id',
        'rating',
        'is_liked',
        'comment',
        'sentiment'
    ];


    protected $casts = [
        'rating' => 'integer',
        'is_liked' => 'boolean',
        'comment' => 'string'
        
    ];

   public function user()
   {
      return $this->belongsTo(User::class, 'user_id'); 
    }

  public function monument() 
  {
        return $this->belongsTo(Monument::class, 'monument_id');
    }

   public function likes()  {
        return $this->hasMany(ReviewLike::class);
    }

    public function isLikedBy(?int $userId): bool{
        if (! $userId) {
            return false;
        }

        return $this->likes()->where('user_id', $userId)->exists();
    }
}
