@extends('layouts.admin')

@section('title', 'Data Event')
@section('heading', 'DATA EVENT')

@section('content')
<div class="card-se p-3">
    <h2 class="h6 fw-bold">Data Event Olahraga</h2>
    <div class="d-flex gap-2 flex-wrap mb-3">
        <a href="{{ route('admin.events.create') }}" class="btn btn-se">Add Data</a>
        <a href="{{ route('admin.events.pdf') }}" target="_blank" class="btn btn-outline-secondary">PDF</a>
    </div>

    <div class="table-responsive">
        <table id="tabel-event" class="table table-bordered table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Event</th>
                    <th>Gambar</th>
                    <th>Nama Event</th>
                    <th>Tanggal</th>
                    <th>Tempat</th>
                    <th>Penanggung Jawab</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($events as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->id_event }}</td>
                        <td><img src="{{ $item->gambar_url }}" alt="" class="table-thumb"></td>
                        <td>{{ $item->nama_event }}</td>
                        <td data-order="{{ $item->tanggal->format('Y-m-d') }}">{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $item->tempat }}</td>
                        <td>{{ $item->penanggung_jawab }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.events.show', $item) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            <a href="{{ route('admin.events.edit', $item) }}" class="btn btn-sm btn-success">Edit</a>
                            <form action="{{ route('admin.events.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data event ini?')">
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
<script>
    $(function () {
        $('#tabel-event').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            columnDefs: [{ orderable: false, targets: [2, 7] }],
            language: {
                search: 'Search:',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'Showing 0 to 0 of 0 entries',
                emptyTable: 'Belum ada data event.',
                zeroRecords: 'Data tidak ditemukan.',
                paginate: { previous: 'Previous', next: 'Next' }
            }
        });
    });
</script>
@endpush
