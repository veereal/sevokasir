@extends('layouts.app')
@section('title', 'Peminjaman saya')
@section('content')
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow"><span class="eyebrow-line"></span AREA PENGGUNA</span><h1>Aktivitas <em>ruangmu.</em></h1><p>Pantau semua pengajuan dan keputusan pengelola dalam satu tempat.</p></div></section>
<section class="section account-section"><div class="container"><div class="account-heading"><div><span class="eyebrow">RIWAYAT PENGAJUAN</span><h2>Halo, {{ auth()->user()->name }}.</h2></div><a class="button button-primary" href="{{ route('rooms.index') }}">Cari ruangan <span>↗</span></a></div>
    @if($bookings->count())
        <div class="booking-list">@foreach($bookings as $booking)
            <a class="booking-row" href="{{ route('account.bookings.show', $booking) }}"><div class="booking-date-box"><b>{{ $booking->booking_date->format('d') }}</b><span>{{ strtoupper($booking->booking_date->translatedFormat('M')) }}</span></div><div class="booking-row-main"><span class="booking-code">{{ $booking->booking_code }} · {{ $booking->room->name }}</span><h3>{{ $booking->activity_title }}</h3><p>{{ $booking->booking_date->translatedFormat('l, d F Y') }} · {{ $booking->time_range }} · {{ $booking->participants }} peserta</p></div><div class="booking-row-right"><span class="status status-{{ $booking->status }}">{{ $booking->status_label }}</span><span class="row-arrow">↗</span></div></a>
        @endforeach</div>
        <div class="pagination-wrap">{{ $bookings->links() }}</div>
    @else
        <div class="empty-state account-empty"><span>▤</span><h3>Belum ada pengajuan.</h3><p>Mulai dengan menemukan ruangan yang sesuai dengan kegiatanmu.</p><a href="{{ route('rooms.index') }}" class="button button-primary">Jelajahi ruangan <span>↗</span></a></div>
    @endif
</div></section>
@endsection
