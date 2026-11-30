<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="refresh" content="15">
<title>Dashboard Grafik — SEVokasi</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<style>
  :root { --bg:#f5f6f8; --card:#ffffff; --text:#1d2330; --muted:#6b7280; }
  @media (prefers-color-scheme: dark) {
    :root:not([data-theme="light"]) { --bg:#0f1218; --card:#181c25; --text:#e6e8ee; --muted:#9aa3b2; }
  }
  * { box-sizing: border-box; }
  body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
         background:var(--bg); color:var(--text); padding:24px; }
  h1 { margin:0 0 4px; font-size:1.5rem; }
  .sub { color:var(--muted); margin-bottom:20px; font-size:.95rem; }
  .warn { background:#fff4e5; color:#8a4b00; padding:12px; border-radius:8px; margin-bottom:16px; font-size:.9rem; }
  .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:12px; margin-bottom:16px; }
  .card { background:var(--card); border-radius:12px; padding:16px; }
  .card .k { color:var(--muted); font-size:.8rem; text-transform:uppercase; letter-spacing:.04em; }
  .card .v { font-size:1.8rem; font-weight:700; margin-top:4px; }
  .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(340px,1fr)); gap:16px; }
  .panel { background:var(--card); border-radius:12px; padding:16px; }
  .panel.wide { grid-column:1 / -1; }
  .panel h2 { font-size:1rem; margin:0 0 4px; }
  .panel p { color:var(--muted); font-size:.85rem; margin:0 0 12px; }
  .chart-box { position:relative; height:320px; }
  .chart-box.short { height:260px; }
  .note { font-size:.85rem; color:var(--muted); margin-top:16px; line-height:1.5; }
</style>
</head>
<body>

<h1>Dashboard Grafik — SEVokasi</h1>
<div class="sub">Data langsung dari database MySQL. Snapshot ketersediaan: <span>{{ $data['slot'] ?? 'belum ada' }}</span></div>

@unless($data['has_snapshot'])
  <div class="warn">
    Belum ada data ketersediaan. Tambahkan jadwal melalui database atau dashboard.
  </div>
@endunless

<div class="cards">
  <div class="card"><div class="k">Total ruangan</div><div class="v">{{ $data['total_rooms'] }}</div></div>
  <div class="card"><div class="k">Ruangan aktif</div><div class="v">{{ $data['active_rooms'] }}</div></div>
  <div class="card"><div class="k">Tersedia</div><div class="v" style="color:#22a06b">{{ $data['status']['available'] }}</div></div>
  <div class="card"><div class="k">Disetujui</div><div class="v" style="color:#f59e0b">{{ $data['status']['approved'] }}</div></div>
  <div class="card"><div class="k">Tidak tersedia</div><div class="v" style="color:#e5484d">{{ $data['status']['unavailable'] }}</div></div>
</div>

<div class="grid">
  <div class="panel">
    <h2>1. Komposisi status ketersediaan</h2>
    <p>Proporsi status seluruh ruangan pada snapshot terbaru.</p>
    <div class="chart-box"><canvas id="chStatus"></canvas></div>
  </div>

  <div class="panel">
    <h2>2. Ruangan per gedung</h2>
    <p>Jumlah ruangan di setiap gedung dari katalog.</p>
    <div class="chart-box"><canvas id="chBuilding"></canvas></div>
  </div>

  <div class="panel">
    <h2>3. Fasilitas terbanyak</h2>
    <p>Sepuluh fasilitas yang paling sering tersedia di ruangan.</p>
    <div class="chart-box"><canvas id="chFacility"></canvas></div>
  </div>

  <div class="panel">
    <h2>4. Riwayat pembaruan data</h2>
    <p>Jumlah ruangan pada 10 pembaruan data terakhir. Hijau = berhasil, merah = gagal.</p>
    <div class="chart-box"><canvas id="chRuns"></canvas></div>
  </div>

  <div class="panel wide">
    <h2>5. Pengajuan peminjaman</h2>
    <p>Jumlah pengajuan dari web SEVokasi berdasarkan status. Diperbarui otomatis setiap 15 detik.</p>
    <div class="chart-box short"><canvas id="chBooking"></canvas></div>
  </div>
</div>

<div class="note">
  Status merupakan snapshot untuk tanggal dan interval yang diminta, bukan data real-time.
  Verifikasi ulang jadwal kepada unit pengelola sebelum menggunakan ruangan.
</div>

<script>
const D = @json($data);

const C = { green:'#22a06b', amber:'#f59e0b', red:'#e5484d', blue:'#3b82f6', grey:'#9ca3af' };
Chart.defaults.font.family = 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif';

// 1. Komposisi status (doughnut)
function buildStatusChart() {
    const s = D.status;
    const total = s.available + s.approved + s.unavailable;

    new Chart(document.getElementById('chStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Disetujui', 'Tidak tersedia'],
            datasets: [{
                data: [s.available, s.approved, s.unavailable],
                backgroundColor: [C.green, C.amber, C.red],
                borderWidth: 0
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: c => `${c.label}: ${c.raw} (${total ? (c.raw / total * 100).toFixed(1) : 0}%)`
                    }
                }
            }
        }
    });
}

// 2. Ruangan per gedung (bar vertikal)
function buildBuildingChart() {
    if (D.buildings.labels.length === 0) return;

    new Chart(document.getElementById('chBuilding'), {
        type: 'bar',
        data: {
            labels: D.buildings.labels,
            datasets: [{
                label: 'Jumlah ruangan',
                data: D.buildings.values,
                backgroundColor: C.blue,
                borderRadius: 6,
                maxBarThickness: 48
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
                    ticks: { autoSkip: false, maxRotation: 45, minRotation: 0 }
                },
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
}

// 3. Fasilitas terbanyak (bar horizontal)
function buildFacilityChart() {
    if (D.facilities.labels.length === 0) return;

    new Chart(document.getElementById('chFacility'), {
        type: 'bar',
        data: {
            labels: D.facilities.labels,
            datasets: [{
                label: 'Ruangan',
                data: D.facilities.values,
                backgroundColor: C.blue,
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
}

// 4. Riwayat pembaruan data (hijau = berhasil, merah = gagal)
function buildRunsChart() {
    if (D.runs.length === 0) return;

    new Chart(document.getElementById('chRuns'), {
        type: 'bar',
        data: {
            labels: D.runs.map(r => '#' + r.id),
            datasets: [{
                label: 'Ruang ditemukan',
                data: D.runs.map(r => r.found),
                backgroundColor: D.runs.map(r => r.status === 'success' ? C.green : C.red),
                borderRadius: 6
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        afterLabel: ctx => 'Status: ' + D.runs[ctx.dataIndex].status
                    }
                }
            },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
}

// 5. Pengajuan peminjaman (bar, dari tabel bookings)
function buildBookingChart() {
    new Chart(document.getElementById('chBooking'), {
        type: 'bar',
        data: {
            labels: D.bookings.labels,
            datasets: [{
                label: 'Pengajuan',
                data: D.bookings.values,
                backgroundColor: [C.amber, C.green, C.red, C.grey, C.blue],
                borderRadius: 6
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
}

buildStatusChart();
buildBuildingChart();
buildFacilityChart();
buildRunsChart();
buildBookingChart();
</script>
</body>
</html>