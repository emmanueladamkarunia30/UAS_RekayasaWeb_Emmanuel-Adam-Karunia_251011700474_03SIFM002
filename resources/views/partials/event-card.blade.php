<div class="event-card">
    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_event }}">
    <div class="body">
        <div class="d-flex justify-content-between align-items-center mb-2 gap-2 flex-wrap">
            <span class="date-badge">{{ $item->tanggal->translatedFormat('d F Y') }}</span>
            @if ($item->cabang_olahraga)
                <span class="small fw-semibold text-muted-se">{{ $item->cabang_olahraga }}</span>
            @endif
        </div>
        <h3 class="h6 fw-bold mb-2">{{ $item->nama_event }}</h3>
        <p class="small text-muted-se mb-1"><strong>Tempat:</strong> {{ $item->tempat }}</p>
        <p class="small text-muted-se mb-3"><strong>PJ:</strong> {{ $item->penanggung_jawab }}</p>
        <a href="{{ route('events.show', $item) }}" class="btn btn-sm btn-outline-se mt-auto align-self-start">Lihat Detail</a>
    </div>
</div>
