<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Monument;
use App\Models\MonumentReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; 

class MonumentController extends Controller
{
    public function index(): JsonResponse
    {
        $monuments = Monument::select([
            'id', 'name', 'origin_region', 'image_url',
            'average_rating', 'total_likes', 'latitude', 'longitude', 'history_description', 'total_comment'
        ])->get();

        return response()->json([
            'success' => true, 
            'message' => 'Katalog monumen berhasil diambil',
            'data' => $monuments,
        ]);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $monument = Monument::find($id);

        if (!$monument) {
            return response()->json([
                'success' => false,
                'message' => 'Monumen tidak ditemukan',
            ], 404);
        }

        $userReview = null;
        if ($request->user()) {
            $userReview = MonumentReview::where('user_id', $request->user()->id)
                ->where('monument_id', $id)
                ->first();
        }

        return response()->json([
            'success' => true, 
            'message' => 'Detail monumen berhasil diambil',
            'data' => [
                'monument' => $monument,
                'user_review' => $userReview,
            ],
        ]);
    }

    public function storeFeedback(Request $request, $id): JsonResponse
    {
        $request->validate([
            'rating' => 'nullable|integer|min:1|max:5',
            'is_liked' => 'required|boolean',
            'comment' => 'required|string|max:150'
        ]);

        $rating = $request->rating;
        if ($rating >= 4) {
            $sentiment = 'baik';
        } elseif ($rating == 3) {
            $sentiment = 'biasa';
        }else {
            $sentiment = 'buruk';
        }
        

        $monument = Monument::findOrFail($id);
        $userId = $request->user()->id;

        DB::transaction(function () use ($request, $monument, $userId, $sentiment) {
            MonumentReview::updateOrCreate(
                ['user_id' => $userId, 'monument_id' => $monument->id],
                [
                    'rating' => $request->rating,
                    'is_liked' => $request->is_liked,
                    'comment' => $request->comment,
                    'sentiment' => $sentiment
                ]
            );

            $avgRating = MonumentReview::where('monument_id', $monument->id)
                ->whereNotNull('rating')
                ->avg('rating') ?? 0.00;

            $totalLikes = MonumentReview::where('monument_id', $monument->id)
                ->where('is_liked', true)
                ->count();

            $totalCommented = MonumentReview::where('monument_id', $monument->id)
                ->whereNotNull('comment')
                ->where('comment', '!=', '')
                ->count();

            $monument->update([
                'average_rating' => round($avgRating, 2),
                'total_likes' => $totalLikes,
                'total_comment'=> $totalCommented
            ]);
        });

        return response()->json([
            'success' => true, 
            'message' => 'Terima kasih atas ulasan dan apresiasi Anda!',
        ]);
    }
    // fungsi untuk menyimpan monument
    public function store(Request $request): JsonResponse
    {

       

        $validator = Validator::make($request->all(), [
            'name'          => 'required|required|string|max:150',
            'origin_region' => 'required|nullable|string|max:150',
            'latitude'      => 'required|required|numeric',
            'longitude'     => 'required|required|numeric',
            'image_url'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'history_description' => 'required|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada kesalahan validasi',
                'data' => $validator->errors(),
            ], 422);
        }

            $path = $request->file('image_url')->store('monument_images', 'public');

            $monument = Monument::create([
            'name'          => $request->name,
            'origin_region' => $request->origin_region,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'image_url'        => '/storage/' . $path,
            'history_description' => $request->history_description,
            ]);
            
        return response()->json([
            'success' => true,
            'message' => 'data berhasil ditambahkan',
            'data' => $monument,
        ], 201);
        }


        
    

    public function update(Request $request, $id): JsonResponse
    {
        $monument = Monument::find($id);

        if (!$monument) {
            return response()->json([
                'success' => false,
                'message' => 'Monumen tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'          => 'sometimes|required|string|max:150',
            'origin_region' => 'sometimes|nullable|string|max:150',
            'latitude'      => 'sometimes|required|numeric',
            'longitude'     => 'sometimes|required|numeric',
            'image_url'        => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
            'history_description' => 'sometimes|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada kesalahan validasi',
                'data' => $validator->errors(),
            ], 422);
        }

        $monument->fill($request->only([
            'name', 'description', 'origin_region', 'latitude', 'longitude', 'history_description'
        ]));

        if ($request->hasFile('image_url')) {
            if ($monument->image_url) {
                $oldPath = str_replace('/storage/', '', $monument->image_url);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath); 
                }
            }

            $path = $request->file('image_url')->store('monument_images', 'public');
            $monument->image_url = '/storage/' . $path; 
        }

        $monument->save();

        return response()->json([
            'success' => true,
            'message' => 'Monumen berhasil diperbarui',
            'data' => $monument,
        ], 200);
    }
    

    public function destroy($id): JsonResponse
    {
        $monument = Monument::find($id);

        if (!$monument) {
            return response()->json([
                'success' => false,
                'message' => 'Monumen tidak ditemukan',
            ], 404);
        }

        $hasEvents = Event::where('monument_id', $id)->exists();
        if ($hasEvents) {
            return response()->json([
                'success' => false,
                'message' => 'Monumen tidak bisa dihapus karena masih memiliki event terkait. Hapus atau pindahkan event tersebut terlebih dahulu.',
            ], 409);
        }

        MonumentReview::where('monument_id', $id)->delete();

        if ($monument->image_url) {
            $path = str_replace('/storage/', '', $monument->image_url);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $monument->delete();

        return response()->json([
            'success' => true,
            'message' => 'Monumen berhasil dihapus',
        ], 200);
    }

    public function getAdmindashboardReview(Request $request) : jsonResponse {
        $summary= [
            'total_reviews' => MonumentReview::count(),
            'total_baik' => MonumentReview::where('sentiment', 'baik')->count(),
            'total_biasa' => MonumentReview::where('sentiment', 'biasa')->count(),
            'total_buruk' => MonumentReview::where('sentiment', 'buruk')->count(),
        ];

            $query = MonumentReview::with([
                'user:id, name, email',
                'monument:id, name, origin_region'
            ]);

            if ($request->has('sentiment') && in_array($request->sentiment, ['baik', 'biasa', 'buruk'])) {
                $query->where('sentiment', $request->sentiment);
            }

            if ($request->has('monument_id')) {
                $query->where('monument_id', $request->monument_id);
                # code...
            }

            $reviews = $query->latest()->get();

            return response()->json([
                'success'=> true, 
                'message' => 'Data ulasan admin berhasil di ambil',
                'summary'=>$summary,
                'data'=> $reviews,
            ]);

        
    }
}