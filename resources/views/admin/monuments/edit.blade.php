<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Monumen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>.btn-primary{--bs-btn-bg:#579f2f;--bs-btn-border-color:#579f2f;--bs-btn-hover-bg:#478426;--bs-btn-hover-border-color:#478426;--bs-btn-active-bg:#478426;--bs-btn-active-border-color:#478426}</style>
</head>
<body class="bg-light"><main class="container py-4 py-md-5" style="max-width: 800px"><a class="text-decoration-none" href="{{ route('admin.monuments.index') }}">← Kembali ke katalog</a><h1 class="h2 my-3">Edit Monumen</h1>
@if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form class="card border-0 shadow-sm" method="POST" action="{{ route('admin.monuments.update', $monument) }}" enctype="multipart/form-data">@csrf @method('PUT')<div class="card-body p-4">
    <div class="mb-3"><label class="form-label">Nama monumen</label><input class="form-control" name="name" value="{{ old('name', $monument->name) }}" required></div>
    <div class="mb-3"><label class="form-label">Daerah asal</label><input class="form-control" name="origin_region" value="{{ old('origin_region', $monument->origin_region) }}" required></div>
    <div class="mb-3"><label class="form-label">Sejarah/deskripsi</label><textarea class="form-control" name="history_description" rows="5" required>{{ old('history_description', $monument->history_description) }}</textarea></div>
    <div class="mb-3"><label class="form-label">Ganti foto <span class="text-secondary">(opsional)</span></label><input class="form-control" name="image" type="file" accept="image/png,image/jpeg"></div>
    @include('admin.partials.location-picker', ['latitudeField' => 'latitude', 'longitudeField' => 'longitude', 'latitude' => $monument->latitude, 'longitude' => $monument->longitude, 'required' => true])
    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
</div></form></main></body></html>
