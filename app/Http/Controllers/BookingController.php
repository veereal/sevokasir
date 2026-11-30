<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\RoomBookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function create(Room $room)
    {
        abort_unless($room->is_active && $room->is_bookable, 404);

        return view('public.booking-create', compact('room'));
    }

    public function store(Request $request, Room $room, RoomBookingService $bookingService)
    {
        abort_unless($room->is_active && $room->is_bookable, 404);

        $validated = $request->validate([
            'activity_title' => ['required', 'string', 'max:180'],
            'activity_description' => ['required', 'string', 'max:5000'],
            'applicant_type' => ['required', 'in:mahasiswa,ormawa,unit,fakultas'],
            'organization' => ['nullable', 'string', 'max:180'],
            'participants' => ['required', 'integer', 'min:1', 'max:5000'],
            'pic_name' => ['required', 'string', 'max:120'],
            'pic_phone' => ['required', 'string', 'max:30'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'letter' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'proposal' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'agree_rules' => ['accepted'],
        ]);

        $letterPath = $request->file('letter')?->store('booking-documents', 'local');
        $proposalPath = $request->file('proposal')?->store('booking-documents', 'local');

        try {
            $booking = $bookingService->create($request->user(), $room, [
                ...collect($validated)->except(['letter', 'proposal', 'agree_rules'])->all(),
                'letter_path' => $letterPath,
                'proposal_path' => $proposalPath,
            ]);
        } catch (\Throwable $exception) {
            if ($letterPath) Storage::disk('local')->delete($letterPath);
            if ($proposalPath) Storage::disk('local')->delete($proposalPath);
            throw $exception;
        }

        return redirect()->route('account.bookings.show', $booking)->with('success', 'Pengajuan berhasil dikirim. Simpan kode '.$booking->booking_code.' untuk memantau statusnya.');
    }

    public function index(Request $request)
    {
        $bookings = Booking::query()->with('room')->where('user_id', $request->user()->id)->latest()->paginate(10);

        return view('account.bookings', compact('bookings'));
    }

    public function show(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        $booking->load(['room', 'reviewer']);

        return view('account.booking-detail', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === 'pending', 403, 'Hanya pengajuan yang masih menunggu verifikasi yang dapat dibatalkan.');

        $booking->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        return back()->with('success', 'Pengajuan berhasil dibatalkan. Slot waktu kembali dapat diajukan.');
    }
}
