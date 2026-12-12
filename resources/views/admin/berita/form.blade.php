@extends('layouts.admin')

@section('title', $berita->exists ? 'Edit Berita' : 'Tambah Berita')
@section('heading', $berita->exists ? 'EDIT BERITA' : 'TAMBAH BERITA')

@section('content')
<form action="{{ $berita->exists ? route('admin.berita.update', $berita) : route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="card-se p-3" novalidate>
    @csrf
    @if ($berita->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold" for="judul">Judul <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $berita->judul) }}" maxlength="200">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="tanggal">Tanggal <span class="text-danger">*</span></label>
            <input type="date" id="tanggal" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $berita->tanggal?->format('Y-m-d')) }}">
            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="status">Status <span class="text-danger">*</span></label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                <option value="terbit" @selected(old('status', $berita->status) === 'terbit')>Terbit</option>
                <option value="draft" @selected(old('status', $berita->status) === 'draft')>Draft</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="isi">Isi Berita <span class="text-danger">*</span></label>
            <textarea id="isi" name="isi" rows="8" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $berita->isi) }}</textarea>
            @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="gambar">Gambar (opsional, jpg/png/webp, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($berita->exists)
                <img src="{{ $berita->gambar_url }}" alt="" height="90" class="mt-2 rounded">
            @endif
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-se">Simpan</button>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
