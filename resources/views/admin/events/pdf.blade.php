<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Event</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 2px 0; color: #0a2540; }
        .sub { color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #dbe5f3; }
        .center { text-align: center; }
        .foot { margin-top: 14px; font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <h1>Laporan Data Event Olahraga</h1>
    <div class="sub">
        Rekayasa Web &middot; Program Studi Sistem Informasi &middot; Universitas Pamulang<br>
        Dicetak pada {{ $dicetak }} oleh {{ $pencetak }} &middot; Total {{ $events->count() }} event
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" style="width:28px">No</th>
                <th style="width:48px">ID Event</th>
                <th>Nama Event</th>
                <th style="width:85px">Cabang</th>
                <th style="width:80px">Tanggal</th>
                <th>Tempat</th>
                <th style="width:110px">Penanggung Jawab</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($events as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="center">{{ $item->id_event }}</td>
                    <td>{{ $item->nama_event }}</td>
                    <td>{{ $item->cabang_olahraga ?? '-' }}</td>
                    <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $item->tempat }}</td>
                    <td>{{ $item->penanggung_jawab }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="foot">Kolom Gambar tersimpan pada sistem dan ditampilkan pada halaman web.</div>
</body>
</html>
