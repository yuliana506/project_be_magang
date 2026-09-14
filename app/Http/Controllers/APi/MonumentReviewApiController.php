<?php

namespace App\Http\Controllers\Api;

use App\Models\Monument;
use App\Models\MonumentReview;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class MonumentReviewApiController extends Controller
{
   public function index(Request $request, Monument $monument){
        $userId = $request->user()?->id;

        $reviews = $monument->reviews()
        ->with('user:id,name,photo')
        ->withCount('likes')
        ->latest()
        ->paginate(10);

        $reviews->getCollection()->transform(function (MonumentReview $review)
        use ($userId){
            return [
                'id' => $review->id,
                'user_name' => $review->user->name ?? 'Anonim',
                'user_avatar'   => $review->user->photo ? url($review->user->photo) : null,
                'rating'        => $review->rating,
                'comment'       => $review->comment,
                'created_at'    => $review->created_at,
                'likes_count'   => $review->likes_count,
                'is_liked'      => $review->isLikedBy($userId)
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $reviews,
        ]
        );
    }


    // toggle like

   public function toggleLike(Request $request, MonumentReview $review) {
        $userId = $request->user()->id;

        $existing = $review->likes()->where('user_id', $userId)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            $review->likes()->create(['user_id' => $userId]);
            $liked = true;
        }

        return response()->json([
            'status' => 'success',
            'liked' => $liked,
            'likes_count' => $review->likes()->count(),
        ]);
    }
}
