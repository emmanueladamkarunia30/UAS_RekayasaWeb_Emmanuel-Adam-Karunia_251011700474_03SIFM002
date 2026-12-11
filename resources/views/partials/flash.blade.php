@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger py-2">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger py-2">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif
