@extends('layouts.app')
@section('title', 'Ruang kampus, lebih mudah ditemukan')
@section('content')
<section class="hero-section sevokasi-hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-line"></span> SEKOLAH VOKASI · IPB UNIVERSITY</div>
            <h1>Ruang untuk<br><em>setiap rencana.</em></h1>
            <p class="hero-lead">Temukan fasilitas, periksa jadwal, dan siapkan kebutuhan peminjaman dalam satu alur yang lebih jelas.</p>
            <div class="hero-actions"><a class="button button-primary" href="{{ route('availability.index') }}">Cek ketersediaan <span>↗</span></a><a class="text-link" href="{{ route('rooms.index') }}">Jelajahi ruangan <span>→</span></a><a class="button button-secondary" href="{{ route('dashboard.grafik') }}">Dashboard grafik <span>↗</span></a></div>
            <div class="hero-meta"><span><i class="dot dot-green"></i> Database fasilitas aktif</span><span>BOGOR · INDONESIA</span></div>
        </div>
        <div class="hero-art sevokasi-dashboard-art">
            <div class="art-top"><span>SEVOKASI / ROOM INDEX</span><span>SV—IPB</span></div>
            <div class="mini-dashboard">
            <div class="mini-dashboard-top"><span>RINGKASAN FASILITAS</span><span class="mini-live"><i></i> SOURCE TRACKED</span></div>
            <div class="mini-dashboard-number"><strong>{{ number_format($roomCount, 0, ',', '.') }}</strong><span>ruangan terindeks</span></div>
            <div class="mini-chart">
                <canvas id="heroChart" aria-label="Status ketersediaan ruangan"></canvas>
            </div>
            <div class="mini-dashboard-bottom">
                <span>DATA: DATABASE SEKOLAH</span>
                <a class="mini-dashboard-link" href="{{ route('dashboard.grafik') }}">Lihat dashboard lengkap <span aria-hidden="true">↗</span></a>
            </div>
        </div>
            <div class="hero-art-foot"><span>ROOMS · SCHEDULES · REQUESTS</span><span>01 / SV</span></div>
        </div>
    </div>
</section>

<section class="search-band sevokasi-search-band">
    <div class="container search-panel sevokasi-search-panel">
        <div class="search-intro"><span class="eyebrow">PENCARIAN JADWAL</span><h2>Ruang tersedia kapan?</h2><p>Pilih tanggal dan rentang waktu yang dibutuhkan.</p></div>
        <form action="{{ route('availability.index') }}" method="GET" class="quick-search availability-quick-search">
            <label><span>Tanggal</span><input type="date" name="date" value="{{ now('Asia/Jakarta')->toDateString() }}" required></label>
            <label><span>Mulai</span><input type="time" name="start" value="08:00" min="06:00" max="21:59" required></label>
            <label><span>Selesai</span><input type="time" name="end" value="10:00" min="06:01" max="22:00" required></label>
            <button class="button button-dark" type="submit">Cari slot <span>↗</span></button>
        </form>
    </div>
</section>

<section class="section section-rooms sevokasi-room-section">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">KATALOG FASILITAS</span><h2>Kenali ruangnya.<br><em>Atur kegiatannya.</em></h2></div><a class="text-link" href="{{ route('rooms.index') }}">Lihat semua ruangan <span>→</span></a></div>
        <div class="room-grid">
            @forelse($rooms as $room)
                @include('components.room-card', ['room' => $room])
            @empty
                <div class="empty-state wide-empty"><span>⌕</span><h3>Belum ada data ruangan</h3><p>Data katalog dapat ditambahkan oleh administrator melalui dashboard aplikasi atau PHPMyAdmin.</p><a class="text-link" href="{{ route('availability.index') }}">Lihat halaman ketersediaan <span>→</span></a></div>
            @endforelse
        </div>
    </div>
</section>

<section class="sevokasi-flow-section">
    <div class="container sevokasi-flow-grid">
        <div><span class="eyebrow">ALUR PENGGUNAAN</span><h2>Lebih ringkas.<br><em>Lebih terarah.</em></h2><p>Mulai dari memeriksa jadwal sumber, memilih ruangan, lalu mengajukan kebutuhan kegiatan.</p></div>
        <div class="sevokasi-flow-list">
            <a href="{{ route('availability.index') }}"><span>01</span><b>Periksa ketersediaan</b><small>Pilih tanggal dan rentang waktu.</small><i>↗</i></a>
            <a href="{{ route('rooms.index') }}"><span>02</span><b>Kenali fasilitas</b><small>Lihat lokasi, kapasitas, dan informasi ruang.</small><i>↗</i></a>
            <a href="{{ route('guide') }}"><span>03</span><b>Ajukan peminjaman</b><small>Ikuti alur dan persyaratan yang tersedia.</small><i>↗</i></a>
        </div>
    </div>
</section>

<section class="sevokasi-source-strip"><div class="container"><span class="source-mark">SV</span><div><b>Data tersimpan</b><p>Katalog ruangan dan jadwal tersimpan pada database aplikasi dengan informasi tanggal pembaruan.</p></div></div></section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(() => {
    const el = document.getElementById('heroChart');
    if (!el || typeof Chart === 'undefined') return;

    const url = '{{ url('/api/grafik-ringkasan') }}';
    let chart = null;

    async function refreshHero() {
        try {
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            const d = await res.json();

            if (!d.has_snapshot) {
                el.parentElement.innerHTML = '<div class="mini-empty">Belum ada snapshot ketersediaan</div>';
                return;
            }

            const values = [d.available, d.approved, d.unavailable];

            if (!chart) {
                Chart.defaults.color = '#9aa3b2';
                chart = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: ['Tersedia', 'Disetujui', 'Tidak tersedia'],
                        datasets: [{
                            data: values,
                            backgroundColor: ['#22a06b', '#f59e0b', '#e5484d'],
                            borderRadius: 6,
                            maxBarThickness: 40
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: c => `${c.raw} ruangan` } }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { autoSkip: false, color: '#c9cfd9', font: { size: 11 } }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: 'rgba(255,255,255,.08)' }
                            }
                        }
                    }
                });
            } else {
                chart.data.datasets[0].data = values;
                chart.update();
            }
        } catch (e) {
            // Jika gagal, grafik terakhir tetap tampil
        }
    }

    refreshHero();
    setInterval(refreshHero, 15000);
})();
</script>
@endsection