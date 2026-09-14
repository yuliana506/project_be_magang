<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Event;
use App\Models\Monument;
use App\Models\MonumentReview;

class AdminController extends Controller
{
    // Menampilkan form login admin
    public function login()
    {
        return view('admin.login');
    }

    // Memproses email dan password admin
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak valid.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->role !== 'admin') {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Akun ini tidak memiliki akses admin.'
            ]);
        }

        return redirect()->route('admin.dashboard');
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    // Halaman setelah login
    public function dashboard()
    {
        return view('admin.dashboard', [
            'monuments' => Monument::orderBy('name')->get(['id', 'name']),
            'monumentCount' => Monument::count(),
            'eventCount' => Event::count(),
        ]);
    }

    public function monuments(Request $request)
    {
        $search = trim((string) $request->query('search'));

        return view('admin.monuments.index', [
            'monuments' => Monument::query()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('origin_region', 'like', "%{$search}%")
                            ->orWhere('history_description', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function editMonument(Monument $monument)
    {
        return view('admin.monuments.edit', compact('monument'));
    }

    /** Simpan data monumen dari dashboard admin. */
    public function storeMonument(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'origin_region' => ['required', 'string', 'max:150'],
            'history_description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $imagePath = $request->file('image')->store('monument_images', 'public');

        Monument::create([
            'name' => $validated['name'],
            'origin_region' => $validated['origin_region'],
            'history_description' => $validated['history_description'],
            'image_url' => '/storage/' . $imagePath,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Data monumen berhasil disimpan.');
    }

    public function updateMonument(Request $request, Monument $monument)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'origin_region' => ['required', 'string', 'max:150'],
            'history_description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $data = collect($validated)->except('image')->all();

        if ($request->hasFile('image')) {
            $data['image_url'] = '/storage/' . $request->file('image')->store('monument_images', 'public');
            $this->deletePublicFile($monument->image_url);
        }

        $monument->update($data);

        return redirect()->route('admin.monuments.index')
            ->with('success', 'Data monumen berhasil diperbarui.');
    }

    public function destroyMonument(Monument $monument)
    {
        $this->deletePublicFile($monument->image_url);
        $monument->delete();

        return redirect()->route('admin.monuments.index')
            ->with('success', 'Data monumen berhasil dihapus.');
    }

    public function events(Request $request)
    {
        $search = trim((string) $request->query('search'));

        return view('admin.events.index', [
            'events' => Event::with('monument:id,name')
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('location_name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%")
                            ->orWhereHas('monument', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                    });
                })
                ->latest('start_date')
                ->paginate(12)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function editEvent(Event $event)
    {
        return view('admin.events.edit', [
            'event' => $event,
            'monuments' => Monument::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Simpan data event dari dashboard admin. */
    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'monument_id' => ['nullable', 'exists:monuments,id'],
            'title' => ['required', 'string', 'max:255'],
            'location_name' => ['required', 'string', 'max:255'],
            'banner_image' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['required', 'string'],
        ]);

        $bannerPath = $request->file('banner_image')->store('event_banners', 'public');

        Event::create([
            ...$validated,
            'banner_image' => '/storage/' . $bannerPath,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Data event berhasil disimpan.');
    }

    public function updateEvent(Request $request, Event $event)
    {
        $validated = $request->validate([
            'monument_id' => ['nullable', 'exists:monuments,id'],
            'title' => ['required', 'string', 'max:255'],
            'location_name' => ['required', 'string', 'max:255'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['required', 'string'],
        ]);

        $data = collect($validated)->except('banner_image')->all();

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = '/storage/' . $request->file('banner_image')->store('event_banners', 'public');
            $this->deletePublicFile($event->banner_image);
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroyEvent(Event $event)
    {
        $this->deletePublicFile($event->banner_image);
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Data event berhasil dihapus.');
    }

    private function deletePublicFile(?string $url): void
    {
        if (! $url) {
            return;
        }

        $path = str_replace('/storage/', '', $url);

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function getAdminDashboardReviews(Request $request)
{
    $summary = [
        'total_reviews' => MonumentReview::count(),
        'total_baik'    => MonumentReview::where('sentiment', 'baik')->count(),
        'total_biasa'   => MonumentReview::where('sentiment', 'biasa')->count(),
        'total_buruk'   => MonumentReview::where('sentiment', 'buruk')->count(),
    ];

    $sentiment = $request->input('sentiment', 'buruk');

    if (!in_array($sentiment, ['baik', 'biasa', 'buruk'])) {
        $sentiment = 'buruk';
    }

    $query = MonumentReview::with(['user:id,name', 'monument:id,name'])->where('sentiment', $sentiment);

    if ($request->filled('monument_id')) {
        $query->where('monument_id', $request->monument_id);
    }

    $reviews = $query->latest()->paginate(10)->withQueryString();

    return view('admin.reviews', compact('summary', 'reviews', 'sentiment'));
}

    public function getAdminDashboardSummary(Request $request)
{
    // Ambil statistik global sentiment
    $summary = [
        'total_reviews' => MonumentReview::count(),
        'total_baik'    => MonumentReview::where('sentiment', 'baik')->count(),
        'total_biasa'   => MonumentReview::where('sentiment', 'biasa')->count(),
        'total_buruk'   => MonumentReview::where('sentiment', 'buruk')->count(),
    ];

    // Ambil daftar review dengan kategori BURUK untuk ditindaklanjuti admin
    $badReviews = MonumentReview::with([
        'user:id,name', 'monument:id,name'])
        ->where('sentiment', 'buruk')
        ->latest()
        ->get();

    return response()->json([
        'status'      => 'success',
        'summary'     => $summary,
        'bad_reviews' => $badReviews,
    ]);
}


}
