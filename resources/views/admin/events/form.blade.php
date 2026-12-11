@extends('layouts.admin')

@section('title', $event->exists ? 'Edit Event' : 'Tambah Event')
@section('heading', $event->exists ? 'EDIT EVENT' : 'TAMBAH EVENT')

@section('content')
<form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="card-se p-3" novalidate>
    @csrf
    @if ($event->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        @if ($event->exists)
            <div class="col-md-3">
                <label class="form-label fw-semibold">ID Event</label>
                <input type="text" class="form-control" value="{{ $event->id_event }}" disabled>
            </div>
        @endif
        <div class="{{ $event->exists ? 'col-md-9' : 'col-12' }}">
            <label class="form-label fw-semibold" for="nama_event">Nama Event <span class="text-danger">*</span></label>
            <input type="text" id="nama_event" name="nama_event" class="form-control @error('nama_event') is-invalid @enderror" value="{{ old('nama_event', $event->nama_event) }}" maxlength="150">
            @error('nama_event')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="cabang_olahraga">Cabang Olahraga <span class="text-danger">*</span></label>
            <select id="cabang_olahraga" name="cabang_olahraga" class="form-select @error('cabang_olahraga') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                @foreach (\App\Models\Event::CABANG as $opsi)
                    <option value="{{ $opsi }}" @selected(old('cabang_olahraga', $event->cabang_olahraga) === $opsi)>{{ $opsi }}</option>
                @endforeach
            </select>
            @error('cabang_olahraga')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="tanggal">Tanggal <span class="text-danger">*</span></label>
            <input type="date" id="tanggal" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $event->tanggal?->format('Y-m-d')) }}">
            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="penanggung_jawab">Penanggung Jawab <span class="text-danger">*</span></label>
            <input type="text" id="penanggung_jawab" name="penanggung_jawab" class="form-control @error('penanggung_jawab') is-invalid @enderror" value="{{ old('penanggung_jawab', $event->penanggung_jawab) }}" maxlength="100">
            @error('penanggung_jawab')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="tempat">Tempat <span class="text-danger">*</span></label>
            <input type="text" id="tempat" name="tempat" class="form-control @error('tempat') is-invalid @enderror" value="{{ old('tempat', $event->tempat) }}" maxlength="150">
            @error('tempat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $event->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="gambar">Gambar (opsional, jpg/png/webp, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Jika dikosongkan, gambar otomatis mengikuti cabang olahraga.</div>
            @if ($event->exists)
                <img src="{{ $event->gambar_url }}" alt="" height="90" class="mt-2 rounded">
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-se">Simpan</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
