<article class="room-card">
    <a class="room-card-visual room-visual-{{ $loop->index % 4 }}" href="{{ route('rooms.show', $room) }}">
        <span class="room-index">{{ str_pad((string) ($loop->iteration ?? 1), 2, '0', STR_PAD_LEFT) }}</span>
        <span class="room-visual-label">{{ strtoupper($room->category) }}</span>
        <span class="room-symbol">{{ $room->category === 'Laboratorium komputer' ? '⌘' : ($room->category === 'Ruang belajar' ? '◫' : '▤') }}</span>
        <span class="room-card-open">↗</span>
    </a>
    <div class="room-card-content">
        <div class="room-card-meta"><span>{{ $room->building }}</span><span>{{ $room->capacity_label }}</span></div>
        <h3><a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit($room->description, 105) }}</p>
        <div class="room-card-bottom"><span class="room-unit">{{ $room->managing_unit ?: 'Unit pengelola belum dicantumkan' }}</span><a href="{{ route('rooms.show', $room) }}" aria-label="Lihat {{ $room->name }}">Lihat detail <span>→</span></a></div>
    </div>
</article>
