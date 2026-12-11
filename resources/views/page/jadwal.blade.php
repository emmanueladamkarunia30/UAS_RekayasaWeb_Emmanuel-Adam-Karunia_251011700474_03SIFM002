@extends('layouts.public')

@section('title', 'Jadwal Event')

@section('content')
<section class="page-hero py-5">
    <div class="container">
        <h1 class="h2 section-title mb-2">Jadwal Event</h1>
        <p class="text-muted-se mb-0">Agenda event olahraga dikelompokkan per bulan.</p>
    </div>
</section>

<section class="container py-5">
    @forelse ($perBulan as $bulan => $items)
        <h2 class="h5 text-se fw-bold mb-3">{{ $bulan }}</h2>
        <div class="card-se mb-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Tanggal</th><th>Event</th><th>Cabang</th><th>Tempat</th><th>Penanggung Jawab</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td class="text-nowrap">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                                <td class="fw-semibold">{{ $item->nama_event }}</td>
                                <td>{{ $item->cabang_olahraga ?? '-' }}</td>
                                <td>{{ $item->tempat }}</td>
                                <td>{{ $item->penanggung_jawab }}</td>
                                <td><a href="{{ route('events.show', $item) }}" class="btn btn-sm btn-outline-se">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="alert alert-light border text-center">Belum ada jadwal event.</div>
    @endforelse
</section>
@endsection
