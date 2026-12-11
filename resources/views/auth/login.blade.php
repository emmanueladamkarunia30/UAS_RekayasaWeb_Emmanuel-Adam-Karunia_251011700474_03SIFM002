<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Sport Event</title>
    <link rel="icon" href="{{ asset('imags/logo-sport-event.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-bg">
    <div class="card-se p-4 w-100 shadow" style="max-width:400px">
        <div class="text-center mb-3">
            <img src="{{ asset('imags/logo-sport-event.jpeg') }}" alt="Logo" width="80" height="80" class="rounded-circle" style="object-fit:cover">
            <h1 class="h4 text-se fw-bold mt-2 mb-0">Login</h1>
            <p class="small text-muted-se mb-0">Sport Event &middot; Halaman Admin</p>
        </div>

        @include('partials.flash')

        <form action="{{ route('login.attempt') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Email / Username</label>
                <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required autofocus autocomplete="username">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" id="remember" name="remember" value="1" class="form-check-input">
                <label for="remember" class="form-check-label">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-se w-100">Login</button>
        </form>

        <p class="text-center small text-muted-se mt-3 mb-1">
            Email : <strong>admin@example.com</strong><br>
            Username : <strong>admin</strong><br>
            Password : <strong>admin123</strong><br>
            Rekayasa Web | SI UNPAM
        </p>
        <p class="text-center small mb-0"><a href="{{ route('home') }}">&larr; Kembali ke beranda</a></p>
    </div>
</div>
</body>
</html>
