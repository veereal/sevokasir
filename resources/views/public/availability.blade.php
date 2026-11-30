@extends('layouts.app')
@section('title', 'Ketersediaan ruangan')
@section('content')
<section class="availability-page">
    <div class="container">
        <div class="availability-heading">
            <div>
                <div class="eyebrow"><span class="eyebrow-line"></span> DATA KETERSEDIAAN</div>
                <h1>Cek ruang,<br><em>sebelum mengajukan.</em></h1>
                <p>Data ruang dan jadwal ditampilkan dari database untuk tanggal serta interval yang dipilih.</p>
            </div>
            <div class="availability-source-card">
                <span class="source-pulse"></span>
                <div><b>Database fasilitas</b><small>{{ $latestSync?->finished_at ? 'Pembaruan terakhir '.$latestSync->finished_at->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : 'Belum ada pembaruan data' }}</small></div>
            </div>
        </div>

        <form class="availability-filter" method="GET" action="{{ route('availability.index') }}">
            <label><span>Tanggal</span><input type="date" name="date" value="{{ $date }}" required></label>
            <label><span>Mulai</span><input type="time" name="start" value="{{ $start }}" min="06:00" max="21:59" required></label>
            <label><span>Selesai</span><input type="time" name="end" value="{{ $end }}" min="06:01" max="22:00" required></label>
            <button class="button button-primary" type="submit">Periksa ketersediaan <span>↗</span></button>
        </form>
        @if(!$validInterval)
            <div class="availability-message error">Interval tidak valid. Pilih jam mulai setelah 06.00 dan jam selesai setelah jam mulai, maksimal 22.00 WIB.</div>
        @elseif($snapshots->isNotEmpty())
            <div class="availability-results-head">
                <div><b>{{ $snapshots->count() }}</b> ruangan memiliki snapshot untuk {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }} · {{ $start }}–{{ $end }} WIB</div>
                <span>Data bukan status real-time</span>
            </div>
            <div class="availability-results">
                @foreach($snapshots as $snapshot)
                    <article class="availability-room-card">
                        <div class="availability-room-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="availability-room-main">
                            <div class="availability-room-meta"><span>{{ $snapshot->room->building }}</span><span>{{ $snapshot->room->category }}</span></div>
                            <h2><a href="{{ route('rooms.show', $snapshot->room) }}">{{ $snapshot->room->name }}</a></h2>
                            <p>{{ $snapshot->room->capacity_label }}@if($snapshot->note) · {{ $snapshot->note }}@endif</p>
                        </div>
                        <div class="availability-room-status status-{{ $snapshot->status }}">
                            <i></i><span>{{ $snapshot->status_label }}</span>
                            <small>Diambil {{ $snapshot->fetched_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB</small>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="availability-empty-panel">
                <div class="empty-icon">⌕</div>
                <div><span class="eyebrow">BELUM ADA DATA JADWAL</span><h2>Data untuk interval ini belum tersedia.</h2><p>Tambahkan atau perbarui data jadwal melalui dashboard. Data pada interval lain tidak digunakan untuk interval ini.</p></div>
            </div>
        @endif
        <div class="availability-footnote"><b>Catatan data</b><p>Status pada SEVokasi adalah data tersimpan pada waktu pembaruan. Periksa ulang jadwal dengan unit pengelola sebelum kegiatan dipastikan.</p></div>
    </div>
</section>
@endsection
