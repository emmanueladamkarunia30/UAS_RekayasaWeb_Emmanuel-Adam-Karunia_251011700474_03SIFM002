@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
<section class="page-hero py-5">
    <div class="container">
        <h1 class="h2 section-title mb-2">Galeri</h1>
        <p class="text-muted-se mb-0">Dokumentasi dan foto event olahraga.</p>
    </div>
</section>

<section class="container py-4">
    @if ($dokumentasi->isNotEmpty())
        <h2 class="h5 text-se fw-bold mb-3">Dokumentasi</h2>
        <div class="row g-3 mb-5">
            @foreach ($dokumentasi as $foto)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="cabang-card" style="height:200px" title="{{ $foto->keterangan }}">
                        <img src="{{ $foto->gambar_url }}" alt="{{ $foto->judul }}">
                        <span>{{ $foto->judul }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <h2 class="h5 text-se fw-bold mb-3">Foto Event</h2>
    <div class="d-flex gap-2 flex-wrap mb-4">
        <a href="{{ route('galeri') }}" class="chip {{ request('cabang') ? '' : 'active' }}">Semua</a>
        @foreach ($cabang as $nama)
            <a href="{{ route('galeri', ['cabang' => $nama]) }}" class="chip {{ request('cabang') === $nama ? 'active' : '' }}">{{ $nama }}</a>
        @endforeach
    </div>

    <div class="row g-3">
        @forelse ($galeri as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('events.show', $item) }}" class="cabang-card" style="height:200px">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_event }}">
                    <span>{{ $item->nama_event }}</span>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border text-center">Belum ada foto.</div></div>
        @endforelse
    </div>
</section>
@endsection
