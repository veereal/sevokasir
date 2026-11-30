<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomAvailabilitySnapshot extends Model
{
    protected $fillable = [
        'room_id', 'source', 'availability_date', 'requested_start', 'requested_end',
        'status', 'status_label', 'note', 'source_payload', 'fetched_at',
    ];

    protected function casts(): array
    {
        return [
            'availability_date' => 'date',
            'source_payload' => 'array',
            'fetched_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->attributes['status_label'] ?? match ($this->status) {
            'available' => 'Tersedia',
            'pending' => 'Sedang diproses',
            'class' => 'Jadwal kuliah',
            'approved' => 'Peminjaman disetujui',
            'unavailable' => 'Tidak tersedia',
            default => 'Belum diketahui',
        };
    }
}
