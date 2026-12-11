@extends('layouts.public')

@section('title', 'Daftar Event')

@section('content')
<section class="page-hero py-5">
    <div class="container">
        <h1 class="h2 section-title mb-2">Daftar Event Olahraga</h1>
        <p class="text-muted-se mb-0">Cari dan filter event berdasarkan nama, tempat, atau cabang olahraga.</p>
    </div>
</section>

<section class="container py-4">
    <form method="GET" action="{{ route('events') }}" class="row g-2 mb-3">
        @if (request('cabang'))
            <input type="hidden" name="cabang" value="{{ request('cabang') }}">
        @endif
        <div class="col-md-9">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama event, tempat, atau penanggung jawab...">
        </div>
        <div class="col-md-3 d-grid">
            <button type="submit" class="btn btn-se">Cari</button>
        </div>
    </form>

    <div class="d-flex gap-2 flex-wrap mb-4">
        <a href="{{ route('events', array_filter(['q' => request('q')])) }}" class="chip {{ request('cabang') ? '' : 'active' }}">Semua</a>
        @foreach ($cabang as $nama)
            <a href="{{ route('events', array_filter(['cabang' => $nama, 'q' => request('q')])) }}" class="chip {{ request('cabang') === $nama ? 'active' : '' }}">{{ $nama }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($events as $item)
            <div class="col-md-6 col-lg-4">@include('partials.event-card')</div>
        @empty
            <div class="col-12"><div class="alert alert-light border text-center">Event tidak ditemukan.</div></div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $events->links() }}</div>
</section>
@endsection
