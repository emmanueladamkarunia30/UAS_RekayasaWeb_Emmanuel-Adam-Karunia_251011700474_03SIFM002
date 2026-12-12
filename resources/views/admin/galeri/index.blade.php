@extends('layouts.admin')

@section('title', 'Galeri')
@section('heading', 'GALERI')

@section('content')
<div class="card-se p-3">
    <h2 class="h6 fw-bold">Data Galeri</h2>
    <div class="mb-3"><a href="{{ route('admin.galeri.create') }}" class="btn btn-se">Add Data</a></div>

    <div class="table-responsive">
        <table id="tabel-galeri" class="table table-bordered table-hover align-middle w-100">
            <thead>
                <tr><th>No</th><th>Gambar</th><th>Judul</th><th>Keterangan</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($galeri as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ $item->gambar_url }}" alt="" class="table-thumb"></td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->keterangan }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.galeri.edit', $item) }}" class="btn btn-sm btn-success">Edit</a>
                            <form action="{{ route('admin.galeri.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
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
    @include('admin.partials.datatable', ['id' => 'tabel-galeri', 'nosort' => [1, 4]])
@endpush
