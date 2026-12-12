@extends('layouts.admin')

@section('title', 'Profil')
@section('heading', 'PROFIL')

@section('content')
<form action="{{ route('admin.profil.update') }}" method="POST" class="card-se p-3" novalidate>
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="nama">Nama <span class="text-danger">*</span></label>
            <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $profil->nama) }}" maxlength="150">
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="tagline">Tagline</label>
            <input type="text" id="tagline" name="tagline" class="form-control @error('tagline') is-invalid @enderror" value="{{ old('tagline', $profil->tagline) }}" maxlength="200">
            @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="tentang">Tentang</label>
            <textarea id="tentang" name="tentang" rows="4" class="form-control @error('tentang') is-invalid @enderror">{{ old('tentang', $profil->tentang) }}</textarea>
            @error('tentang')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="visi">Visi</label>
            <textarea id="visi" name="visi" rows="4" class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi) }}</textarea>
            @error('visi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="misi">Misi (satu butir per baris)</label>
            <textarea id="misi" name="misi" rows="4" class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $profil->misi) }}</textarea>
            @error('misi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="alamat">Alamat</label>
            <input type="text" id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $profil->alamat) }}" maxlength="255">
            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profil->email) }}" maxlength="100">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="telepon">Telepon</label>
            <input type="text" id="telepon" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $profil->telepon) }}" maxlength="30">
            @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mt-4">
        <button type="submit" class="btn btn-se">Simpan</button>
        <a href="{{ route('profil') }}" target="_blank" class="btn btn-outline-secondary">Lihat Halaman Profil</a>
    </div>
</form>
@endsection
