@extends('layouts.app')
@section('title', 'Jelajahi ruangan')
@section('content')
<section class="page-hero compact-hero"><div class="container"><div class="eyebrow"><span class="eyebrow-line"></span KATALOG FASILITAS</div><h1>Temukan ruang<br><em>yang tepat.</em></h1><p>Bandingkan lokasi, kapasitas, dan fasilitas sebelum mengajukan peminjaman.</p></div></section>
<section class="section catalog-section"><div class="container">
    <form class="catalog-filters" method="GET" action="{{ route('rooms.index') }}">
        <label class="filter-search"><span>Cari ruangan</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Nama, gedung, atau fasilitas"></label>
        <label><span>Kategori</span><select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select></label>
        <label><span>Minimal kapasitas</span><input type="number" name="capacity" min="1" value="{{ request('capacity') }}" placeholder="Jumlah orang"></label>
        <button class="button button-dark" type="submit">Terapkan filter</button>
        @if(request()->query())<a class="clear-filter" href="{{ route('rooms.index') }}">Reset</a>@endif
    </form>
    <div class="catalog-toolbar"><span><strong>{{ $rooms->total() }}</strong> ruang ditemukan</span><span>Jadwal mengikuti catatan aplikasi</span></div>
    <div class="room-grid">
        @forelse($rooms as $room)
            @include('components.room-card', ['room' => $room])
        @empty
            <div class="empty-state wide-empty"><span>⌕</span><h3>Belum ada ruang yang cocok</h3><p>Coba ubah kata kunci, kategori, atau kapasitas pencarian.</p><a href="{{ route('rooms.index') }}" class="text-link">Hapus filter <span>→</span></a></div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $rooms->links() }}</div>
    <div class="notice-strip"><span>i</span><p><strong>Perlu diketahui.</strong> Katalog dan status jadwal dikelola melalui database aplikasi. Periksa ulang jadwal kepada pengelola sebelum kegiatan dipastikan.</p></div>
</div></section>
@endsection
