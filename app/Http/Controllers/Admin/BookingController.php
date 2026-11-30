<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\RoomBookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query()->with(['room', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->input('date'));
        }
        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($builder) use ($term): void {
                $builder->where('booking_code', 'like', '%'.$term.'%')
                    ->orWhere('activity_title', 'like', '%'.$term.'%')
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$term.'%'));
            });
        }

        $bookings = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['room', 'user', 'reviewer']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking, RoomBookingService $bookingService)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,cancelled,completed'],
            'admin_note' => ['nullable', 'string', 'max:3000'],
        ]);

        if ($validated['status'] === 'approved' && $bookingService->hasConflict($booking)) {
            throw ValidationException::withMessages(['status' => 'Tidak dapat menyetujui pengajuan karena terdapat jadwal aktif yang bertabrakan.']);
        }

        if ($booking->status === 'cancelled' && $validated['status'] !== 'cancelled') {
            throw ValidationException::withMessages(['status' => 'Pengajuan yang telah dibatalkan tidak dapat diaktifkan kembali.']);
        }

        $booking->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'cancelled_at' => $validated['status'] === 'cancelled' ? now() : null,
        ]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function attachment(Booking $booking, string $type)
    {
        abort_unless(in_array($type, ['letter', 'proposal'], true), 404);
        $path = $type === 'letter' ? $booking->letter_path : $booking->proposal_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }
}
