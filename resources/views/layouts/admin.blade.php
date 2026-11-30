<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Pengelola') — SEVokasi</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sevokasi.css') }}">
    <script defer src="{{ asset('assets/app.js') }}"></script>
</head>
<body class="admin-body">
    <aside class="admin-sidebar" data-admin-sidebar>
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">S</span><span class="brand-copy"><strong>SEV<span>OKASI</span></strong><small>MANAGEMENT STUDIO</small></span></a>
        <div class="sidebar-caption">WORKSPACE</div>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>⌂</span> Ringkasan</a>
            <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"><span>▤</span> Pengajuan <small>{{ \App\Models\Booking::where('status', 'pending')->count() }}</small></a>
            <a href="{{ route('admin.rooms.index') }}" class="{{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}"><span>▦</span> Ruangan</a>
        </nav>
        <div class="sidebar-bottom"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div><b>{{ auth()->user()->name }}</b><small>Administrator</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button title="Keluar" type="submit">↗</button></form></div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar"><button class="admin-menu-toggle" data-admin-toggle type="button">☰</button><div><span class="eyebrow">SEVOKASI / PENGELOLA</span><strong>@yield('section', 'Overview')</strong></div><a class="admin-public-link" href="{{ route('home') }}" target="_blank">Lihat portal ↗</a></header>
        @if(session('success'))<div class="admin-alert success">✓ {{ session('success') }}</div>@endif
        @if($errors->any())<div class="admin-alert error"><strong>Ada data yang perlu diperiksa:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <main class="admin-content">@yield('content')</main>
    </div>
</body>
</html>
