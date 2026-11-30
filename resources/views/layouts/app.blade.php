<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SEVokasi') — SEVokasi</title>
    <meta name="description" content="SEVokasi membantu civitas kampus menemukan ruangan, memeriksa jadwal aplikasi, dan mengajukan peminjaman secara tertata.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sevokasi.css') }}">
    <script defer src="{{ asset('assets/app.js') }}"></script>
</head>
<body>
    <div class="topline"><div class="container topline-inner"><span>IPB UNIVERSITY · BOGOR</span><span>ROOM & FACILITY INFORMATION PORTAL</span></div></div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="SEVokasi beranda">
                <span class="brand-mark">S</span>
                <span class="brand-copy"><strong>SEV<span>OKASI</span></strong><small>ROOM & FACILITY PORTAL</small></span>
            </a>
            <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" data-nav-toggle><span></span><span></span></button>
            <nav class="main-nav" data-nav-menu>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">Jelajahi Ruang</a>
                <a href="{{ route('availability.index') }}" class="{{ request()->routeIs('availability.*') ? 'active' : '' }}">Ketersediaan</a>
                <a href="{{ route('guide') }}" class="{{ request()->routeIs('guide') ? 'active' : '' }}">Panduan</a>
                @auth
                    <a href="{{ route('account.bookings') }}" class="{{ request()->routeIs('account.*') ? 'active' : '' }}">Peminjaman Saya</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-admin">Panel Pengelola <span>↗</span></a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="nav-logout">@csrf<button type="submit">Keluar</button></form>
                @else
                    <a class="nav-login" href="{{ route('login') }}">Masuk <span>↗</span></a>
                @endauth
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div class="container flash-wrap"><div class="flash flash-success" role="status"><span>✓</span>{{ session('success') }}<button type="button" data-dismiss aria-label="Tutup">×</button></div></div>
    @endif
    @if($errors->any())
        <div class="container flash-wrap"><div class="flash flash-error" role="alert"><span>!</span><div><strong>Periksa kembali data yang kamu masukkan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" data-dismiss aria-label="Tutup">×</button></div></div>
    @endif

    <main>@yield('content')</main>

    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand"><a class="brand brand-light" href="{{ route('home') }}"><span class="brand-mark">S</span><span class="brand-copy"><strong>SEV<span>OKASI</span></strong><small>ROOM & FACILITY PORTAL</small></span></a><p>Ruang kampus, fasilitas, dan jadwal kegiatan Sekolah Vokasi IPB dalam satu tampilan.</p></div>
            <div class="footer-col"><b>Jelajahi</b><a href="{{ route('rooms.index') }}">Katalog ruangan</a><a href="{{ route('availability.index') }}">Ketersediaan jadwal</a><a href="{{ route('guide') }}">Alur pengajuan</a><a href="{{ route('account.bookings') }}">Peminjaman saya</a></div>
            <div class="footer-col"><b>Referensi layanan IPB</b><a href="https://app-dui.ipb.ac.id/reservasi/Home" target="_blank" rel="noopener">Reservasi DUI IPB ↗</a><a href="https://tls.ipb.ac.id/" target="_blank" rel="noopener">Tools Lab Sharing ↗</a><a href="https://kemahasiswaan.ipb.ac.id/peminjaman-ruangan/" target="_blank" rel="noopener">Peminjaman Ditmawa ↗</a></div>
            <div class="footer-note"><span class="eyebrow">CATATAN</span><p>Portal ini merupakan aplikasi mandiri/prototipe dan bukan sistem resmi IPB. Jadwal dan proses pada portal ini tidak terhubung otomatis dengan sistem reservasi unit di IPB.</p></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} SEVOKASI</span><span>Dibangun untuk pengalaman peminjaman yang lebih tertata.</span></div>
    </footer>
</body>
</html>
