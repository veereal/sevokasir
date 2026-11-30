@extends('layouts.app')
@section('title', $room->name)
@section('content')
<section class="detail-hero"><div class="container"><div class="breadcrumbs"><a href="{{ route('home') }}">Beranda</a><span>/</span><a href="{{ route('rooms.index') }}">Ruangan</a><span>/</span><b>{{ $room->name }}</b></div><div class="detail-hero-grid"><div><span class="eyebrow">{{ strtoupper($room->category) }} · {{ $room->code ?: 'FASILITAS IPB' }}</span><h1>{{ $room->name }}</h1><p>{{ $room->description }}</p><div class="detail-location"><span>⌖</span>{{ $room->building }}{{ $room->location_detail ? ' · '.$room->location_detail : '' }}</div></div><div class="detail-hero-art room-visual-1"><span>ROOM PROFILE</span><b>{{ $room->code ?: 'IPB' }}</b><small>{{ strtoupper($room->managing_unit ?: 'IPB UNIVERSITY') }}</small></div></div></div></section>
<section class="section detail-content"><div class="container detail-columns"><div class="detail-main">
    <div class="section-label-row"><span class="eyebrow">01 / INFORMASI RUANG</span><span class="muted-small">DATA KATALOG</span></div>
    <div class="detail-stats"><div><span>Kapasitas maksimum</span><strong>{{ $room->capacity_label }}</strong></div><div><span>Peserta minimum</span><strong>{{ $room->minimum_participants ?: 'Tidak ditentukan' }}</strong></div><div><span>Durasi maksimal</span><strong>{{ $room->maximum_duration_minutes ? ($room->maximum_duration_minutes / 60).' jam' : 'Konfirmasi' }}</strong></div><div><span>Pengelola</span><strong>{{ $room->managing_unit ?: '—' }}</strong></div></div>
    <div class="detail-block"><span class="eyebrow">02 / FASILITAS</span><h2>Yang tersedia di ruang ini.</h2><div class="facility-list">@forelse($room->facilities ?? [] as $facility)<span><i>✓</i>{{ $facility }}</span>@empty<p class="muted-text">Informasi fasilitas belum ditambahkan oleh pengelola.</p>@endforelse</div></div>
    <div class="detail-block"><span class="eyebrow">03 / KETENTUAN PEMINJAMAN</span><h2>Kenali ketentuannya.</h2><div class="policy-copy">{{ $room->booking_policy ?: 'Silakan konfirmasi ketentuan kepada unit pengelola sebelum mengajukan.' }}</div>@if($room->operating_hours)<div class="policy-inline"><span>◷</span><div><b>Jam operasional</b><p>{{ $room->operating_hours }}</p></div></div>@endif</div>
    <div class="detail-block"><span class="eyebrow">04 / TATA TERTIB</span><div class="policy-copy">{{ $room->general_rules ?: 'Ikuti arahan dan ketentuan dari pengelola ruangan.' }}</div></div>

</div>
<aside class="detail-aside">
    <div class="booking-aside-card"><span class="eyebrow">CEK DATA JADWAL</span><h3>Rencanakan waktumu.</h3><p>Pilih tanggal dan rentang waktu untuk melihat status terakhir yang tersimpan.</p>
        <label class="field-label">Tanggal penggunaan<input type="date" data-availability-date min="{{ today()->toDateString() }}" value="{{ today()->toDateString() }}"></label>
        <div class="form-two"><label class="field-label">Mulai<input type="time" data-availability-start value="08:00" min="06:00" max="21:59"></label><label class="field-label">Selesai<input type="time" data-availability-end value="10:00" min="06:01" max="22:00"></label></div>
        <div class="availability-result" data-availability-result data-url="{{ route('rooms.availability', $room) }}"><span class="availability-loading">Pilih tanggal untuk memuat jadwal.</span></div>
        <div class="availability-legend"><span><i class="free-dot"></i> Snapshot sumber</span><span><i class="busy-dot"></i> Pengajuan lokal</span></div>
        @if($room->is_bookable)<a class="button button-primary button-full" href="{{ route('bookings.create', $room) }}">Ajukan peminjaman <span>↗</span></a>@else<div class="button button-disabled button-full">Hubungi pengelola</div>@endif
        <small class="disclaimer">Data jadwal dapat berubah. Verifikasi kembali kepada pengelola sebelum memastikan kegiatan.</small>
    </div>
    <div class="aside-support"><span>PERLU DIINGAT</span><p>Slot yang bertabrakan dengan pengajuan berstatus menunggu atau disetujui tidak dapat diajukan kembali melalui aplikasi ini.</p></div>
</aside></div></section>
@endsection
