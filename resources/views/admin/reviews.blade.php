<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Ulasan - Panel Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        .bg-primary { background-color: #579f2f !important; }
        .btn-primary { --bs-btn-bg: #579f2f; --bs-btn-border-color: #579f2f; }
        .summary-card { transition: transform .15s ease, box-shadow .15s ease; text-decoration: none; display: block; }
        .summary-card:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important; }
        .summary-card.active { outline: 2px solid currentColor; outline-offset: 2px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Panel Admin</a>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-light btn-sm" href="{{ route('admin.monuments.index') }}">Katalog Monumen</a>
            <a class="btn btn-outline-light btn-sm" href="{{ route('admin.events.index') }}">Katalog Event</a>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Daftar Ulasan Masuk</h1>
            <p class="text-secondary mb-0">Pantau feedback pengguna dan tindak lanjuti ulasan buruk.</p>
        </div>
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.monuments.index') }}">← Kembali ke Monumen</a>
    </div>

    <!-- Ringkasan Sentiment (klik untuk filter tabel) -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-secondary small">Total Ulasan</div>
                <div class="fs-4 fw-bold text-dark">{{ $summary['total_reviews'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.reviews.index', array_merge(request()->except('page'), ['sentiment' => 'baik'])) }}"
               class="card summary-card border-0 shadow-sm p-3 border-start border-success border-4 {{ $sentiment === 'baik' ? 'active' : '' }}">
                <div class="text-secondary small">Kategori Baik</div>
                <div class="fs-4 fw-bold text-success">{{ $summary['total_baik'] ?? 0 }}</div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.reviews.index', array_merge(request()->except('page'), ['sentiment' => 'biasa'])) }}"
               class="card summary-card border-0 shadow-sm p-3 border-start border-warning border-4 {{ $sentiment === 'biasa' ? 'active' : '' }}">
                <div class="text-secondary small">Kategori Biasa</div>
                <div class="fs-4 fw-bold text-warning">{{ $summary['total_biasa'] ?? 0 }}</div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.reviews.index', array_merge(request()->except('page'), ['sentiment' => 'buruk'])) }}"
               class="card summary-card border-0 shadow-sm p-3 border-start border-danger border-4 {{ $sentiment === 'buruk' ? 'active' : '' }}">
                <div class="text-secondary small">Kategori Buruk</div>
                <div class="fs-4 fw-bold text-danger">{{ $summary['total_buruk'] ?? 0 }}</div>
            </a>
        </div>
    </div>

    <!-- Tabel Ulasan (dinamis sesuai kategori terpilih) -->
    @php
        $config = [
            'baik'  => ['title' => 'Ulasan Kategori Baik',   'class' => 'text-success'],
            'biasa' => ['title' => 'Ulasan Kategori Biasa',  'class' => 'text-warning'],
            'buruk' => ['title' => 'Ulasan Buruk Memerlukan Tindak Lanjut', 'class' => 'text-danger'],
        ][$sentiment];
    @endphp

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0 {{ $config['class'] }}">{{ $config['title'] }}</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Monumen</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $index => $review)
                        <tr>
                            <td>{{ $reviews->firstItem() + $index }}</td>
                            <td><strong>{{ $review->user->name ?? 'Anonim' }}</strong></td>
                            <td>{{ $review->monument->name ?? '-' }}</td>
                            <td><span class="badge text-bg-warning">★ {{ $review->rating }}</span></td>
                            <td class="small text-secondary">{{ $review->comment ?? 'Tidak ada komentar' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">
                                Tidak ada ulasan kategori {{ $sentiment }} yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</main>

</body>
</html>