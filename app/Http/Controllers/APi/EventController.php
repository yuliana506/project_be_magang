<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    // fungsi menampilkan daftar event
    public function index(Request $request): JsonResponse
    {
        $events = Event::with('monument:id,name,latitude,longitude')
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Daftar event berhasil diambil',
            'data'    => $events,
        ]);
    }

    // fungsi untuk menampilkan detail event
    public function show(Request $request, $id): JsonResponse
    {
        $event = Event::with('monument:id,name,latitude,longitude')->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail event berhasil diambil',
            'data'    => [
                'event' => $event,
            ],
        ]);
    }

    // fungsi untuk meng update data
    public function update(Request $request, $id): JsonResponse
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'monument_id'   => 'nullable|exists:monuments,id',
            'title'         => 'nullable|string|max:150',
            'banner_image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'location_name' => 'nullable|string|max:150',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            'description'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada kesalahan validasi',
                'data'    => $validator->errors(),
            ], 422);
        }

        $data = $request->only([
            'monument_id', 'title', 'location_name', 'latitude', 'longitude',
            'start_date', 'end_date', 'description',
        ]);

        $data = array_filter($data, fn ($value) => !is_null($value));

        try {
            DB::transaction(function () use ($request, $event, $data) {
                if ($request->hasFile('banner_image')) {
                    $oldPath = $event->banner_image
                        ? str_replace('/storage/', '', $event->banner_image)
                        : null;

                    $newPath = $request->file('banner_image')->store('event_banners', 'public');
                    $data['banner_image'] = '/storage/' . $newPath;

                    $event->update($data);

                    // hapus banner lama hanya setelah data baru berhasil disimpan
                    if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                } else {
                    $event->update($data);
                }
            });
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui event',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil diperbarui',
            'data'    => $event->fresh(),
        ], 200);
    }

    // fungsi untuk menyimpan data baru
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'monument_id'   => 'required|exists:monuments,id',
            'title'         => 'required|string|max:150',
            'banner_image'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'location_name' => 'nullable|string|max:150',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'description'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada kesalahan validasi',
                'data'    => $validator->errors(),
            ], 422);
        }

        $path = $request->file('banner_image')->store('event_banners', 'public');

        try {
            $event = DB::transaction(function () use ($request, $path) {
                return Event::create([
                    'monument_id'   => $request->monument_id,
                    'title'         => $request->title,
                    'banner_image'  => '/storage/' . $path,
                    'location_name' => $request->location_name,
                    'latitude'      => $request->latitude,
                    'longitude'     => $request->longitude,
                    'start_date'    => $request->start_date,
                    'end_date'      => $request->end_date,
                    'description'   => $request->description,
                ]);
            });
        } catch (\Throwable $e) {
            // rollback file upload kalau create gagal, supaya tidak jadi file yatim
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan event',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil ditambahkan',
            'data'    => $event,
        ], 201);
    }

    // fungsi untuk menghapus data
    public function destroy($id): JsonResponse
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan',
            ], 404);
        }

        if ($event->banner_image) {
            $path = str_replace('/storage/', '', $event->banner_image);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil dihapus',
        ], 200);
    }
}
