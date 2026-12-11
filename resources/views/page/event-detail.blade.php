@extends('layouts.public')

@section('title', $event->nama_event)

@section('content')
<section class="container py-5">
    <a href="{{ route('events') }}" class="small">&larr; Kembali ke daftar event</a>
    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <img src="{{ $event->gambar_url }}" alt="{{ $event->nama_event }}" class="detail-img">
        </div>
        <div class="col-lg-5">
            @if ($event->cabang_olahraga)
                <span class="date-badge mb-2">{{ $event->cabang_olahraga }}</span>
            @endif
            <h1 class="h3 fw-bold mt-2">{{ $event->nama_event }}</h1>
            <table class="table table-borderless mb-3">
                <tr><th style="width:150px">ID Event</th><td>{{ $event->id_event }}</td></tr>
                <tr><th>Tanggal</th><td>{{ $event->tanggal->translatedFormat('l, d F Y') }}</td></tr>
                <tr><th>Tempat</th><td>{{ $event->tempat }}</td></tr>
                <tr><th>Penanggung Jawab</th><td>{{ $event->penanggung_jawab }}</td></tr>
            </table>
            @if ($event->deskripsi)
                <p class="text-muted-se">{{ $event->deskripsi }}</p>
            @endif
        </div>
    </div>

    @if ($lain->isNotEmpty())
        <h2 class="h4 section-title mt-5 mb-4">Event Lainnya</h2>
        <div class="row g-4">
            @foreach ($lain as $item)
                <div class="col-md-6 col-lg-4">@include('partials.event-card')</div>
            @endforeach
        </div>
    @endif
</section>
@endsection
