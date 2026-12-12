@extends('layouts.public')

@section('title', $berita->judul)

@section('content')
<section class="container py-5">
    <a href="{{ route('berita') }}" class="small">&larr; Kembali ke berita</a>
    <div class="row justify-content-center mt-2">
        <div class="col-lg-9">
            <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}" class="detail-img mb-3">
            <span class="date-badge">{{ $berita->tanggal->translatedFormat('l, d F Y') }}</span>
            @if ($berita->status !== 'terbit')
                <span class="badge text-bg-secondary ms-1">Draft</span>
            @endif
            <h1 class="h3 fw-bold mt-3">{{ $berita->judul }}</h1>
            <div class="mt-3">{!! nl2br(e($berita->isi)) !!}</div>
        </div>
    </div>

    @if ($lain->isNotEmpty())
        <h2 class="h4 section-title mt-5 mb-4">Berita Lainnya</h2>
        <div class="row g-4">
            @foreach ($lain as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="event-card">
                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}">
                        <div class="body">
                            <span class="date-badge align-self-start mb-2">{{ $item->tanggal->translatedFormat('d F Y') }}</span>
                            <h3 class="h6 fw-bold">{{ $item->judul }}</h3>
                            <a href="{{ route('berita.show', $item) }}" class="btn btn-sm btn-outline-se mt-auto align-self-start">Baca</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
