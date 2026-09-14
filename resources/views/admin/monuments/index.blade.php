<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Monumen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        .bg-primary { background-color: #579f2f !important; }
        .btn-primary { --bs-btn-bg: #579f2f; --bs-btn-border-color: #579f2f; --bs-btn-hover-bg: #478426; --bs-btn-hover-border-color: #478426; --bs-btn-active-bg: #478426; --bs-btn-active-border-color: #478426; }
        .btn-outline-primary { --bs-btn-color: #579f2f; --bs-btn-border-color: #579f2f; --bs-btn-hover-bg: #579f2f; --bs-btn-hover-border-color: #579f2f; }
    </style>
</head>
<body class="bg-light">

{{-- Navbar Header --}}
<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Panel Admin</a>
        
        <!-- Pembungkus tombol navigasi kanan -->
        <div class="d-flex gap-2 align-items-center">
            <a class="btn btn-outline-light btn-sm" href="{{ route('admin.events.index') }}">Katalog Event</a>
            <a class="btn btn-light btn-sm fw-bold text-success" href="{{ route('admin.reviews.index') }}">
                💬 Kelola Ulasan
            </a>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Katalog Monumen</h1>
            <p class="text-secondary mb-0">Kelola seluruh data monumen.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.dashboard') }}">+ Tambah Monumen</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form class="row g-2 mb-4" method="GET" action="{{ route('admin.monuments.index') }}">
        <div class="col-sm-8 col-md-6">
            <label class="visually-hidden" for="search">Cari monumen</label>
            <input class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Cari nama, daerah, atau deskripsi monumen">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
        @if ($search !== '')
            <div class="col-auto">
                <a class="btn btn-outline-secondary" href="{{ route('admin.monuments.index') }}">Reset</a>
            </div>
        @endif
    </form>

    @if ($search !== '')
        <p class="text-secondary">Hasil pencarian untuk: <strong>{{ $search }}</strong></p>
    @endif

    <div class="row g-4">
        @forelse ($monuments as $monument)
            <div class="col-md-6 col-lg-4">
                <article class="card border-0 shadow-sm h-100">
                    <img class="card-img-top object-fit-cover" src="{{ $monument->image_url }}" alt="{{ $monument->name }}" style="height: 190px">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5">{{ $monument->name }}</h2>
                        <p class="text-secondary small mb-2">{{ $monument->origin_region }}</p>
                        
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge text-bg-warning">★ {{ number_format($monument->average_rating ?? 0, 1) }}</span>
                            <span class="badge text-bg-danger">♥ {{ number_format($monument->total_likes ?? 0) }} suka</span>
                        </div>
                        
                        <p class="card-text small">{{ \Illuminate\Support\Str::limit($monument->history_description, 120) }}</p>
                        
                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.monuments.edit', $monument) }}">Edit</a>
                            
                            <!-- Tambahan: Tombol Ulasan khusus per monumen -->
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.reviews.index', ['monument_id' => $monument->id]) }}">
                                💬 Ulasan
                            </a>

                            <form method="POST" action="{{ route('admin.monuments.destroy', $monument) }}" onsubmit="return confirm('Hapus monumen ini? Event terkait tidak ikut dihapus.');">
                                @csrf 
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <p class="text-secondary">Belum ada data monumen.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $monuments->links() }}</div>
</main>

</body>
</html>