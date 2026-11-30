<?php

namespace App\Http\Controllers;

use App\Models\RoomAvailabilitySnapshot;
use App\Models\SourceSyncRun;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'start' => ['nullable', 'date_format:H:i'],
            'end' => ['nullable', 'date_format:H:i'],
        ]);

        $date = $validated['date'] ?? now('Asia/Jakarta')->toDateString();
        $start = $validated['start'] ?? '08:00';
        $end = $validated['end'] ?? '10:00';
        $validInterval = $start < $end && $start >= '06:00' && $end <= '22:00';

        $snapshots = collect();
        if ($validInterval) {
            $snapshots = RoomAvailabilitySnapshot::query()
                ->with('room')
                ->whereDate('availability_date', $date)
                ->whereTime('requested_start', $start)
                ->whereTime('requested_end', $end)
                ->whereHas('room', fn ($query) => $query->where('is_active', true))
                ->orderByRaw("CASE status WHEN 'available' THEN 0 WHEN 'pending' THEN 1 WHEN 'class' THEN 2 WHEN 'approved' THEN 3 WHEN 'unavailable' THEN 4 ELSE 5 END")
                ->orderBy('room_id')
                ->get();
        }

        $latestSync = SourceSyncRun::query()->where('source', 'catalog')->where('status', 'success')->latest('finished_at')->first();

        return view('public.availability', compact(
            'date', 'start', 'end', 'validInterval', 'snapshots', 'latestSync'
        ));
    }
}
