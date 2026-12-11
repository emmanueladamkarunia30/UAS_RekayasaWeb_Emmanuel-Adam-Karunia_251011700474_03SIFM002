@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge text-bg-warning mb-3">Agenda Olahraga Kampus</span>
                <h1 class="display-4">Temukan &amp; Ikuti Event Olahraga Favoritmu</h1>
                <p class="lead mb-4">Informasi lengkap jadwal, tempat, dan penanggung jawab berbagai event olahraga: basket, futsal, bulutangkis, lari, padel, dan masih banyak lagi.</p>
                <div class="d-flex gap-2 flex-wrap mb-4">
                    <a href="{{ route('events') }}" class="btn btn-warning btn-lg fw-bold">Lihat Semua Event</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Login Admin</a>
                </div>
                <div class="d-flex gap-3 flex-wrap">
                    <div class="hero-stat"><strong>{{ $stat['event'] }}</strong>Event</div>
                    <div class="hero-stat"><strong>{{ $stat['cabang'] }}</strong>Cabang Olahraga</div>
                    <div class="hero-stat"><strong>{{ $stat['tempat'] }}</strong>Lokasi</div>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <img src="{{ asset('imags/logo-sport-event.jpeg') }}" alt="Logo Sport Event" class="hero-logo">
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="h3 section-title mb-4">Cabang Olahraga</h2>
    <div class="row g-3">
        @foreach ($cabang as $nama => $file)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('events', ['cabang' => $nama]) }}" class="cabang-card">
                    <img src="{{ asset('imags/' . $file) }}" alt="{{ $nama }}">
                    <span>{{ $nama }}</span>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section class="container pb-4">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
        <h2 class="h3 section-title mb-0">Katalog Event</h2>
        <a href="{{ route('events') }}" class="fw-semibold">Lihat semua &rarr;</a>
    </div>
    <div class="row g-4">
        @forelse ($akanDatang as $item)
            <div class="col-md-6 col-lg-4">@include('partials.event-card')</div>
        @empty
            <p class="text-muted-se">Belum ada data event.</p>
        @endforelse
    </div>
</section>
@endsection
