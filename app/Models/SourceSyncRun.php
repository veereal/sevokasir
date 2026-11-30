<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SourceSyncRun extends Model
{
    protected $fillable = [
        'source', 'status', 'requested_date', 'requested_start', 'requested_end',
        'rooms_found', 'snapshots_saved', 'snapshot_path', 'message', 'started_at', 'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_date' => 'date',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }
}
