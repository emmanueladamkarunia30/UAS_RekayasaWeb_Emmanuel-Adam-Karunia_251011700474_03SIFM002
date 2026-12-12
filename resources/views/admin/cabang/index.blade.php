@extends('layouts.admin')

@section('title', 'Cabang Olahraga')
@section('heading', 'CABANG OLAHRAGA')

@section('content')
<div class="card-se p-3">
    <h2 class="h6 fw-bold">Data Cabang Olahraga</h2>
    <div class="mb-3"><a href="{{ route('admin.cabang.create') }}" class="btn btn-se">Add Data</a></div>

    <div class="table-responsive">
        <table id="tabel-cabang" class="table table-bordered table-hover align-middle w-100">
            <thead>
                <tr><th>No</th><th>Gambar</th><th>Nama Cabang</th><th>Deskripsi</th><th>Jumlah Event</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($cabang as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ $item->gambar_url }}" alt="" class="table-thumb"></td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 60) }}</td>
                        <td>{{ $jumlah[$item->nama] ?? 0 }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.cabang.edit', $item) }}" class="btn btn-sm btn-success">Edit</a>
                            <form action="{{ route('admin.cabang.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus cabang ini?')">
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
    @include('admin.partials.datatable', ['id' => 'tabel-cabang', 'nosort' => [1, 5]])
@endpush
