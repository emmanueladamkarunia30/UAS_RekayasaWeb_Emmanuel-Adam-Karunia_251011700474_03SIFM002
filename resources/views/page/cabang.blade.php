@extends('layouts.public')

@section('title', 'Cabang Olahraga')

@section('content')
<section class="page-hero py-5">
    <div class="container">
        <h1 class="h2 section-title mb-2">Cabang Olahraga</h1>
        <p class="text-muted-se mb-0">Pilih cabang olahraga untuk melihat event yang tersedia.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        @foreach ($daftar as $nama => $file)
            <div class="col-sm-6 col-lg-4">
                <div class="event-card">
                    <img src="{{ asset('imags/' . $file) }}" alt="{{ $nama }}">
                    <div class="body">
                        <h2 class="h5 fw-bold">{{ $nama }}</h2>
                        <p class="small text-muted-se">{{ $jumlah[$nama] ?? 0 }} event terdaftar</p>
                        <a href="{{ route('events', ['cabang' => $nama]) }}" class="btn btn-sm btn-outline-se mt-auto align-self-start">Lihat Event</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
