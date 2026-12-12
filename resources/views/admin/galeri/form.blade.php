@extends('layouts.admin')

@section('title', $galeri->exists ? 'Edit Galeri' : 'Tambah Galeri')
@section('heading', $galeri->exists ? 'EDIT GALERI' : 'TAMBAH GALERI')

@section('content')
<form action="{{ $galeri->exists ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="card-se p-3" novalidate>
    @csrf
    @if ($galeri->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold" for="judul">Judul <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $galeri->judul) }}" maxlength="150">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="keterangan">Keterangan</label>
            <input type="text" id="keterangan" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" value="{{ old('keterangan', $galeri->keterangan) }}" maxlength="255">
            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="gambar">Gambar @unless ($galeri->exists)<span class="text-danger">*</span>@endunless (jpg/png/webp, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($galeri->exists)
                <img src="{{ $galeri->gambar_url }}" alt="" height="90" class="mt-2 rounded">
            @endif
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-se">Simpan</button>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
