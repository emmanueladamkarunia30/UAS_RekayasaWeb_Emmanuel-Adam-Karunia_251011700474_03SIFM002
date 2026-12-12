@extends('layouts.admin')

@section('title', 'Berita')
@section('heading', 'BERITA')

@section('content')
<div class="card-se p-3">
    <h2 class="h6 fw-bold">Data Berita</h2>
    <div class="mb-3"><a href="{{ route('admin.berita.create') }}" class="btn btn-se">Add Data</a></div>

    <div class="table-responsive">
        <table id="tabel-berita" class="table table-bordered table-hover align-middle w-100">
            <thead>
                <tr><th>No</th><th>Gambar</th><th>Judul</th><th>Tanggal</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($berita as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ $item->gambar_url }}" alt="" class="table-thumb"></td>
                        <td>{{ $item->judul }}</td>
                        <td data-order="{{ $item->tanggal->format('Y-m-d') }}">{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td><span class="badge {{ $item->status === 'terbit' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($item->status) }}</span></td>
                        <td class="text-nowrap">
                            <a href="{{ route('berita.show', $item) }}" target="_blank" class="btn btn-sm btn-info text-white">Lihat</a>
                            <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-sm btn-success">Edit</a>
                            <form action="{{ route('admin.berita.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    @include('admin.partials.datatable', ['id' => 'tabel-berita', 'nosort' => [1, 5]])
@endpush
