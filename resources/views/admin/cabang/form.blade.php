@extends('layouts.admin')

@section('title', $cabang->exists ? 'Edit Cabang' : 'Tambah Cabang')
@section('heading', $cabang->exists ? 'EDIT CABANG OLAHRAGA' : 'TAMBAH CABANG OLAHRAGA')

@section('content')
<form action="{{ $cabang->exists ? route('admin.cabang.update', $cabang) : route('admin.cabang.store') }}" method="POST" enctype="multipart/form-data" class="card-se p-3" novalidate>
    @csrf
    @if ($cabang->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold" for="nama">Nama Cabang <span class="text-danger">*</span></label>
            <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $cabang->nama) }}" maxlength="100">
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $cabang->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="gambar">Gambar (opsional, jpg/png/webp, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($cabang->exists)
                <img src="{{ $cabang->gambar_url }}" alt="" height="90" class="mt-2 rounded">
            @endif
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-se">Simpan</button>
        <a href="{{ route('admin.cabang.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
