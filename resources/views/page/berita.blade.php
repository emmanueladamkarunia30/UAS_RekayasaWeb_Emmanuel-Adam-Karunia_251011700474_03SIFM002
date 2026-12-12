@extends('layouts.public')

@section('title', 'Berita')

@section('content')
<section class="page-hero py-5">
    <div class="container">
        <h1 class="h2 section-title mb-2">Berita</h1>
        <p class="text-muted-se mb-0">Kabar terbaru seputar event olahraga.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        @forelse ($berita as $item)
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}">
                    <div class="body">
                        <span class="date-badge align-self-start mb-2">{{ $item->tanggal->translatedFormat('d F Y') }}</span>
                        <h2 class="h6 fw-bold">{{ $item->judul }}</h2>
                        <p class="small text-muted-se">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 110) }}</p>
                        <a href="{{ route('berita.show', $item) }}" class="btn btn-sm btn-outline-se mt-auto align-self-start">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border text-center">Belum ada berita.</div></div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $berita->links() }}</div>
</section>
@endsection
