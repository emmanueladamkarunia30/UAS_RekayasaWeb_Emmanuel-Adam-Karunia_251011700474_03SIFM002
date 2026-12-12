@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'DASHBOARD')

@section('content')
@php $warna = ['#0b5ed7', '#16a34a', '#f97316', '#7c3aed', '#0891b2']; @endphp
<div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
    @foreach ($jumlah as $label => $angka)
        <div class="col">
            <div class="stat-card" style="background:{{ $warna[$loop->index % count($warna)] }}">
                <strong>{{ $angka }}</strong>{{ $label }}
            </div>
        </div>
    @endforeach
</div>

<div class="card-se p-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="h6 fw-bold mb-0">Event Terbaru</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.events.create') }}" class="btn btn-sm btn-se">Tambah Event</a>
            <a href="{{ route('admin.events.pdf') }}" target="_blank" class="btn btn-sm btn-outline-se">Export PDF</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>ID</th><th>Gambar</th><th>Nama Event</th><th>Tanggal</th><th>Tempat</th></tr></thead>
            <tbody>
                @forelse ($terbaru as $item)
                    <tr>
                        <td>{{ $item->id_event }}</td>
                        <td><img src="{{ $item->gambar_url }}" alt="" class="table-thumb"></td>
                        <td>{{ $item->nama_event }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $item->tempat }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-se">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
