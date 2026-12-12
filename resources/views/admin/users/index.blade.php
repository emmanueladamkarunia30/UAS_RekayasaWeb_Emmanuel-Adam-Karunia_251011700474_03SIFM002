@extends('layouts.admin')

@section('title', 'User')
@section('heading', 'USER')

@section('content')
<div class="card-se p-3">
    <h2 class="h6 fw-bold">Data User</h2>
    <div class="mb-3"><a href="{{ route('admin.users.create') }}" class="btn btn-se">Add Data</a></div>

    <div class="table-responsive">
        <table id="tabel-user" class="table table-bordered table-hover align-middle w-100">
            <thead>
                <tr><th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($users as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->username }}</td>
                        <td>{{ $item->email }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-sm btn-success">Edit</a>
                            @if ($item->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            @else
                                <span class="badge text-bg-secondary">Akun Anda</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    @include('admin.partials.datatable', ['id' => 'tabel-user', 'nosort' => [4]])
@endpush
