<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Admin Sport Event</title>
    <link rel="icon" href="{{ asset('imags/logo-sport-event.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="admin-wrap">
    <aside class="admin-side pb-3">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            <img src="{{ asset('imags/logo-sport-event.jpeg') }}" alt="Logo" width="36" height="36" class="rounded-circle" style="object-fit:cover">
            SPORT EVENT
        </a>
        <div class="label">Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.events.index') }}" class="item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">Data Event</a>
        <a href="{{ route('admin.profil.edit') }}" class="item {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">Profil</a>
        <a href="{{ route('admin.cabang.index') }}" class="item {{ request()->routeIs('admin.cabang.*') ? 'active' : '' }}">Cabang Olahraga</a>
        <a href="{{ route('admin.berita.index') }}" class="item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">Berita</a>
        <a href="{{ route('admin.galeri.index') }}" class="item {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">Galeri</a>
        <a href="{{ route('admin.users.index') }}" class="item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">User</a>
        <div class="label">Lainnya</div>
        <a href="{{ route('home') }}" target="_blank" class="item">Lihat Website</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <div class="admin-main">
        <div class="admin-top">
            <h1 class="h5 text-se fw-bold mb-0">@yield('heading')</h1>
            <span class="small text-muted-se">{{ auth()->user()->name }} ({{ auth()->user()->username }})</span>
        </div>

        <div class="admin-body">
            @include('partials.flash')
            @yield('content')
        </div>

        <div class="admin-foot">
            <span>&copy; {{ date('Y') }} Prodi Sistem Informasi</span>
            <span>Universitas Pamulang</span>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
