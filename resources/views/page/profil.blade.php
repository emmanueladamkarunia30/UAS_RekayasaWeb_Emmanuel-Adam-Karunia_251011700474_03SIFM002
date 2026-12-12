@extends('layouts.public')

@section('title', 'Profil')

@section('content')
<section class="page-hero py-5">
    <div class="container">
        <h1 class="h2 section-title mb-2">Profil {{ $profil->nama ?: 'Sport Event' }}</h1>
        <p class="text-muted-se mb-0">{{ $profil->tagline ?: 'Mengenal lebih dekat pengelolaan agenda olahraga kampus.' }}</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-4 text-center">
            <img src="{{ asset('imags/logo-sport-event.jpeg') }}" alt="Logo Sport Event" class="hero-logo" style="max-width:280px">
        </div>
        <div class="col-lg-8">
            <h2 class="h4 text-se">Tentang Kami</h2>
            <p>{{ $profil->tentang }} Saat ini tercatat <strong>{{ $total }} event</strong> dari <strong>{{ $jumlahCabang }} cabang olahraga</strong>.</p>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <div class="card-se p-3 h-100">
                        <h3 class="h6 text-se">Visi</h3>
                        <p class="small mb-0">{{ $profil->visi ?: '-' }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-se p-3 h-100">
                        <h3 class="h6 text-se">Misi</h3>
                        @if (count($misi))
                            <ul class="small mb-0 ps-3">
                                @foreach ($misi as $butir)
                                    <li>{{ $butir }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="small mb-0">-</p>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <div class="card-se p-3">
                        <h3 class="h6 text-se">Kontak</h3>
                        <p class="small mb-0">
                            {{ $profil->alamat ?: '-' }}<br>
                            @if ($profil->email) Email: {{ $profil->email }} @endif
                            @if ($profil->telepon) &middot; Telp: {{ $profil->telepon }} @endif
                        </p>
                    </div>
                </div>
            </div>
            <p class="small text-muted-se mt-3 mb-0">Dikembangkan oleh Emmanuel Adam Karunia (251011700474) &middot; 03SIFM002.</p>
        </div>
    </div>
</section>
@endsection
