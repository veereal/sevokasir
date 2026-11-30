<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\SourceSyncRun;
use App\Models\RoomAvailabilitySnapshot;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = Room::query()->where('is_active', true)->orderByDesc('is_featured')->orderBy('name')->take(4)->get();
        $roomCount = Room::query()->where('is_active', true)->count();
        $requestCount = Booking::query()->whereIn('status', ['pending', 'approved'])->count();
        $latestSync = SourceSyncRun::query()->where('source', 'catalog')->where('status', 'success')->latest('finished_at')->first();
        $snapshotCount = RoomAvailabilitySnapshot::query()->count();

        return view('public.home', compact('rooms', 'roomCount', 'requestCount', 'latestSync', 'snapshotCount'));
    }

    public function rooms(Request $request)
    {
        $query = Room::query()->where('is_active', true);

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($builder) use ($term): void {
                $builder->where('name', 'like', '%'.$term.'%')
                    ->orWhere('building', 'like', '%'.$term.'%')
                    ->orWhere('category', 'like', '%'.$term.'%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', (int) $request->input('capacity'));
        }

        $rooms = $query->orderByDesc('is_featured')->orderBy('name')->paginate(9)->withQueryString();
        $categories = Room::query()->where('is_active', true)->distinct()->orderBy('category')->pluck('category');

        return view('public.rooms', compact('rooms', 'categories'));
    }

    public function showRoom(Room $room)
    {
        abort_unless($room->is_active, 404);

        return view('public.room-detail', compact('room'));
    }

    public function availability(Request $request, Room $room)
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start' => ['required', 'date_format:H:i'],
            'end' => ['required', 'date_format:H:i', 'after:start'],
        ]);

        $snapshot = RoomAvailabilitySnapshot::query()
            ->where('room_id', $room->id)
            ->whereDate('availability_date', $validated['date'])
            ->whereTime('requested_start', $validated['start'])
            ->whereTime('requested_end', $validated['end'])
            ->latest('fetched_at')
            ->first();

        $bookings = Booking::query()
            ->where('room_id', $room->id)
            ->whereDate('booking_date', $validated['date'])
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('start_time')
            ->get(['start_time', 'end_time', 'status']);

        return response()->json([
            'room' => $room->name,
            'date' => $validated['date'],
            'source_status' => $snapshot?->status,
            'source_status_label' => $snapshot?->status_label,
            'source_fetched_at' => $snapshot?->fetched_at?->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB',
            'source_note' => $snapshot?->note,
            'busy' => $bookings->map(fn (Booking $booking) => [
                'start' => substr((string) $booking->start_time, 0, 5),
                'end' => substr((string) $booking->end_time, 0, 5),
                'status' => $booking->status,
            ]),
            'note' => 'Status jadwal merupakan data tersimpan dan bukan status real-time. Periksa kembali sebelum memastikan kegiatan.',
        ]);
    }
}
