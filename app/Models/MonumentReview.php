<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonumentReview extends Model
{
    use HasFactory;

    protected$fillable = [
        'user_id',
        'monument_id',
        'rating',
        'is_liked',
    ];


    protected $casts = [
        'rating' => 'integer',
        'is_liked' => 'boolean',
    ];

   public function FunctionName()
   {
      return $this->belongsTo(User::class); 
    }

  public function monument() 
  {
        return $this->belongsTo(Monument::class);
    }
}
