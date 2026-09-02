<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>.bg-primary{background-color:#579f2f!important}.btn-primary{--bs-btn-bg:#579f2f;--bs-btn-border-color:#579f2f;--bs-btn-hover-bg:#478426;--bs-btn-hover-border-color:#478426;--bs-btn-active-bg:#478426;--bs-btn-active-border-color:#478426}.btn-outline-primary{--bs-btn-color:#579f2f;--bs-btn-border-color:#579f2f;--bs-btn-hover-bg:#579f2f;--bs-btn-hover-border-color:#579f2f}</style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary shadow-sm"><div class="container"><a class="navbar-brand mb-0 h1" href="{{ route('admin.dashboard') }}">Panel Admin</a><div class="d-flex align-items-center gap-2"><a class="btn btn-outline-light btn-sm" href="{{ route('admin.monuments.index') }}">Katalog Monumen</a><a class="btn btn-outline-light btn-sm" href="{{ route('admin.events.index') }}">Katalog Event</a><form method="POST" action="{{ route('admin.logout') }}">@csrf <button class="btn btn-outline-light btn-sm">Keluar</button></form></div></div></nav>
<main class="container py-4 py-md-5">
    <div class="mb-4"><h1 class="h2 mb-1">Input Data</h1><p class="text-secondary mb-0">Tambahkan monumen dan event baru ke aplikasi.</p></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><strong>Data belum tersimpan.</strong><ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="row g-4 mb-4"><div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">TOTAL MONUMEN</div><div class="display-6">{{ $monumentCount }}</div></div></div></div><div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">TOTAL EVENT</div><div class="display-6">{{ $eventCount }}</div></div></div></div></div>
    <div class="row g-4">
        <div class="col-lg-6"><section class="card border-0 shadow-sm h-100"><div class="card-body p-4"><h2 class="h4 mb-4">Tambah Monumen</h2><form method="POST" action="{{ route('admin.monuments.store') }}" enctype="multipart/form-data">@csrf
            <div class="mb-3"><label class="form-label">Nama monumen</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
            <div class="mb-3"><label class="form-label">Daerah asal</label><input class="form-control" name="origin_region" value="{{ old('origin_region') }}" required></div>
            <div class="mb-3"><label class="form-label">Sejarah/deskripsi</label><textarea class="form-control" name="history_description" rows="4" required>{{ old('history_description') }}</textarea></div>
            <div class="mb-3"><label class="form-label">Foto monumen</label><input class="form-control" name="image" type="file" accept="image/png,image/jpeg" required></div>
            @include('admin.partials.location-picker', ['latitudeField' => 'latitude', 'longitudeField' => 'longitude', 'required' => true])
            <button class="btn btn-primary" type="submit">Simpan Monumen</button></form></div></section></div>
        <div class="col-lg-6"><section class="card border-0 shadow-sm h-100"><div class="card-body p-4"><h2 class="h4 mb-4">Tambah Event</h2><form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">@csrf
            <div class="mb-3"><label class="form-label">Judul event</label><input class="form-control" name="title" value="{{ old('title') }}" required></div>
            <div class="mb-3"><label class="form-label">Monumen terkait <span class="text-secondary">(opsional)</span></label><select class="form-select" name="monument_id"><option value="">Pilih monumen</option>@foreach($monuments as $monument)<option value="{{ $monument->id }}" @selected(old('monument_id') == $monument->id)>{{ $monument->name }}</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">Lokasi</label><input class="form-control" name="location_name" value="{{ old('location_name') }}" required></div>
            <div class="mb-3"><label class="form-label">Banner event</label><input class="form-control" name="banner_image" type="file" accept="image/png,image/jpeg" required></div>
            <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Mulai</label><input class="form-control" name="start_date" type="datetime-local" value="{{ old('start_date') }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Selesai</label><input class="form-control" name="end_date" type="datetime-local" value="{{ old('end_date') }}" required></div></div>
            @include('admin.partials.location-picker', ['latitudeField' => 'latitude', 'longitudeField' => 'longitude'])
            <div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="3" required>{{ old('description') }}</textarea></div>
            <button class="btn btn-primary" type="submit">Simpan Event</button></form></div></section></div>
    </div>
</main></body></html>
