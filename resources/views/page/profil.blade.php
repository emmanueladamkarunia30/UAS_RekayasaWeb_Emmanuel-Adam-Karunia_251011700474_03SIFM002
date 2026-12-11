@extends('layouts.public')

@section('title', 'Profil')

@section('content')
<section class="page-hero py-5">
    <div class="container">
        <h1 class="h2 section-title mb-2">Profil Sport Event</h1>
        <p class="text-muted-se mb-0">Mengenal lebih dekat pengelolaan agenda olahraga kampus.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-4 text-center">
            <img src="{{ asset('imags/logo-sport-event.jpeg') }}" alt="Logo Sport Event" class="hero-logo" style="max-width:280px">
        </div>
        <div class="col-lg-8">
            <h2 class="h4 text-se">Tentang Kami</h2>
            <p>Sport Event adalah sistem informasi pengelolaan event olahraga yang mencatat jadwal, tempat, dan penanggung jawab setiap kegiatan. Saat ini tercatat <strong>{{ $total }} event</strong> dari <strong>{{ $cabang }} cabang olahraga</strong>.</p>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <div class="card-se p-3 h-100">
                        <h3 class="h6 text-se">Visi</h3>
                        <p class="small mb-0">Menjadi pusat informasi event olahraga yang lengkap, akurat, dan mudah diakses.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-se p-3 h-100">
                        <h3 class="h6 text-se">Misi</h3>
                        <ul class="small mb-0 ps-3">
                            <li>Mendokumentasikan seluruh agenda olahraga.</li>
                            <li>Menyajikan informasi secara informatif dan menarik.</li>
                            <li>Mendorong partisipasi mahasiswa di bidang olahraga.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card-se p-3">
                        <h3 class="h6 text-se">Kontak</h3>
                        <p class="small mb-0">Universitas Pamulang, Jl. Puspitek Raya No 10, Serpong, Tangerang Selatan<br>
                        Program Studi Sistem Informasi &middot; sistem_informasi@unpam.ac.id</p>
                    </div>
                </div>
            </div>
            <p class="small text-muted-se mt-3 mb-0">Dikembangkan oleh Emmanuel Adam Karunia (251011700474) &middot; 03SIFM002.</p>
        </div>
    </div>
</section>
@endsection
