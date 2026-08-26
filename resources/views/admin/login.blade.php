<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>.btn-primary{--bs-btn-bg:#579f2f;--bs-btn-border-color:#579f2f;--bs-btn-hover-bg:#478426;--bs-btn-hover-border-color:#478426;--bs-btn-active-bg:#478426;--bs-btn-active-border-color:#478426}</style>
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<main class="container" style="max-width: 430px">
    <section class="card shadow-sm border-0"><div class="card-body p-4 p-md-5">
        <h1 class="h3 mb-2">Panel Admin</h1><p class="text-secondary mb-4">Masuk untuk mengelola data aplikasi.</p>
        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('admin.authenticate') }}">
            @csrf
            <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
            <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><input class="form-control" id="password" name="password" type="password" required></div>
            <div class="form-check mb-4"><input class="form-check-input" id="remember" name="remember" type="checkbox"><label class="form-check-label" for="remember">Ingat saya</label></div>
            <button class="btn btn-primary w-100" type="submit">Masuk</button>
        </form>
    </div></section>
</main>
</body></html>
