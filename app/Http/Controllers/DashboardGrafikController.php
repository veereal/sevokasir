<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardGrafikController extends Controller
{
    // Halaman dashboard lengkap: /dashboard-grafik
    public function index()
    {
        $slot = $this->latestSlot();
        $status = $slot ? $this->statusCounts($slot) : ['available' => 0, 'approved' => 0, 'unavailable' => 0];

        $rooms = DB::table('rooms')
            ->select('id', 'name', 'building', 'facilities', 'is_active')
            ->get();

        // Ruangan per gedung
        $perBuilding = $rooms
            ->groupBy(fn ($r) => $r->building ?? '-')
            ->map(fn ($g) => $g->count())
            ->sortDesc();

        // Fasilitas terbanyak (kolom facilities berisi JSON array)
        $facilityCounts = [];
        foreach ($rooms as $r) {
            $list = json_decode($r->facilities ?? '[]', true);
            if (! is_array($list)) {
                continue;
            }
            foreach ($list as $f) {
                $f = trim((string) $f);
                if ($f !== '') {
                    $facilityCounts[$f] = ($facilityCounts[$f] ?? 0) + 1;
                }
            }
        }
        arsort($facilityCounts);
        $facilityCounts = array_slice($facilityCounts, 0, 10, true);

        // Riwayat sinkronisasi (10 terakhir, urut kronologis)
        $runs = DB::table('source_sync_runs')
            ->orderByDesc('id')
            ->limit(10)
            ->get(['id', 'status', 'rooms_found', 'snapshots_saved'])
            ->reverse()
            ->values()
            ->map(fn ($r) => [
                'id'     => $r->id,
                'status' => $r->status,
                'found'  => (int) $r->rooms_found,
                'saved'  => (int) $r->snapshots_saved,
            ])
            ->all();

        $data = [
            'has_snapshot'  => $slot !== null,
            'slot'          => $slot ? $this->slotLabel($slot) : null,
            'total_rooms'   => $rooms->count(),
            'active_rooms'  => $rooms->where('is_active', 1)->count(),
            'status'        => $status,
            'buildings'     => [
                'labels' => $perBuilding->keys()->values()->all(),
                'values' => $perBuilding->values()->map(fn ($v) => (int) $v)->all(),
            ],
            'facilities'    => [
                'labels' => array_keys($facilityCounts),
                'values' => array_values($facilityCounts),
            ],
            'runs'          => $runs,
            'bookings'      => $this->bookingCounts(),
        ];

        return view('dashboard.grafik', compact('data'));
    }

    // Dipakai kartu grafik di beranda: /api/grafik-ringkasan
    public function summary(): JsonResponse
    
    {
    $slot = $this->latestSlot();
    $status = $slot
        ? $this->statusCounts($slot)
        : ['available' => 0, 'approved' => 0, 'unavailable' => 0];

    return response()->json([
        'has_snapshot' => $slot !== null,
        'available'    => $status['available'],
        'approved'     => $status['approved'],
        'unavailable'  => $status['unavailable'],
        'slot'         => $slot ? $this->slotLabel($slot) : null,
        'bookings'     => $this->bookingCounts(),
        'updated_at'   => now('Asia/Jakarta')->format('H:i:s'),
    ]);
}

    private function latestSlot(): ?object
    {
        return DB::table('room_availability_snapshots')
            ->orderByDesc('fetched_at')
            ->first(['availability_date', 'requested_start', 'requested_end']);
    }

    private function statusCounts(object $slot): array
    {
        $counts = DB::table('room_availability_snapshots')
            ->where('availability_date', $slot->availability_date)
            ->where('requested_start', $slot->requested_start)
            ->where('requested_end', $slot->requested_end)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'available'   => (int) ($counts['available'] ?? 0),
            'approved'    => (int) ($counts['approved'] ?? 0),
            'unavailable' => (int) ($counts['unavailable'] ?? 0),
        ];
    }

    private function slotLabel(object $slot): string
    {
        return $slot->availability_date . ' '
            . substr($slot->requested_start, 0, 5) . '–'
            . substr($slot->requested_end, 0, 5);
    }

    private function bookingCounts(): array
    {
        $labels = [
            'pending'   => 'Menunggu',
            'approved'  => 'Disetujui',
            'rejected'  => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            'completed' => 'Selesai',
    ];

        $counts = DB::table('bookings')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
        'labels' => array_values($labels),
        'values' => array_map(fn ($k) => (int) ($counts[$k] ?? 0), array_keys($labels)),
        ];
    }
}