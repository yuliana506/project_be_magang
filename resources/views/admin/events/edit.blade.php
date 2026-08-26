<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Event</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>.btn-primary{--bs-btn-bg:#579f2f;--bs-btn-border-color:#579f2f;--bs-btn-hover-bg:#478426;--bs-btn-hover-border-color:#478426;--bs-btn-active-bg:#478426;--bs-btn-active-border-color:#478426}</style>
</head>
<body class="bg-light"><main class="container py-4 py-md-5" style="max-width: 800px"><a class="text-decoration-none" href="{{ route('admin.events.index') }}">← Kembali ke katalog</a><h1 class="h2 my-3">Edit Event</h1>
@if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form class="card border-0 shadow-sm" method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">@csrf @method('PUT')<div class="card-body p-4">
    <div class="mb-3"><label class="form-label">Judul event</label><input class="form-control" name="title" value="{{ old('title', $event->title) }}" required></div>
    <div class="mb-3"><label class="form-label">Monumen terkait</label><select class="form-select" name="monument_id"><option value="">Tidak ada</option>@foreach ($monuments as $monument)<option value="{{ $monument->id }}" @selected(old('monument_id', $event->monument_id) == $monument->id)>{{ $monument->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Lokasi</label><input class="form-control" name="location_name" value="{{ old('location_name', $event->location_name) }}" required></div>
    <div class="mb-3"><label class="form-label">Ganti banner <span class="text-secondary">(opsional)</span></label><input class="form-control" name="banner_image" type="file" accept="image/png,image/jpeg"></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Mulai</label><input class="form-control" name="start_date" type="datetime-local" value="{{ old('start_date', $event->start_date->format('Y-m-d\\TH:i')) }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Selesai</label><input class="form-control" name="end_date" type="datetime-local" value="{{ old('end_date', $event->end_date->format('Y-m-d\\TH:i')) }}" required></div></div>
    @include('admin.partials.location-picker', ['latitudeField' => 'latitude', 'longitudeField' => 'longitude', 'latitude' => $event->latitude, 'longitude' => $event->longitude])
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="4" required>{{ old('description', $event->description) }}</textarea></div>
    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
</div></form></main></body></html>
