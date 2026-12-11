@extends('layouts.admin')

@section('title', 'Detail Event')
@section('heading', 'DETAIL EVENT')

@section('content')
<div class="card-se p-3">
    <div class="row g-4">
        <div class="col-md-4">
            <img src="{{ $event->gambar_url }}" alt="{{ $event->nama_event }}" class="img-fluid rounded">
        </div>
        <div class="col-md-8">
            <table class="table table-borderless mb-0">
                <tr><th style="width:190px">ID Event</th><td>{{ $event->id_event }}</td></tr>
                <tr><th>Nama Event</th><td>{{ $event->nama_event }}</td></tr>
                <tr><th>Cabang Olahraga</th><td>{{ $event->cabang_olahraga ?? '-' }}</td></tr>
                <tr><th>Tanggal</th><td>{{ $event->tanggal->translatedFormat('l, d F Y') }}</td></tr>
                <tr><th>Tempat</th><td>{{ $event->tempat }}</td></tr>
                <tr><th>Penanggung Jawab</th><td>{{ $event->penanggung_jawab }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $event->deskripsi ?: '-' }}</td></tr>
            </table>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-success">Edit</a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
@endsection
