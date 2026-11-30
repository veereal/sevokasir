<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomBookingService
{
    /**
     * Buat pengajuan sambil mengunci baris ruangan agar dua request bersamaan
     * tidak dapat mengambil slot waktu yang sama.
     */
    public function create(User $user, Room $room, array $data): Booking
    {
        return DB::transaction(function () use ($user, $room, $data): Booking {
            $lockedRoom = Room::query()->lockForUpdate()->findOrFail($room->id);

            if (! $lockedRoom->is_active || ! $lockedRoom->is_bookable) {
                throw ValidationException::withMessages([
                    'room_id' => 'Ruangan ini belum menerima pengajuan melalui aplikasi.',
                ]);
            }

            $start = Carbon::createFromFormat('Y-m-d H:i', $data['booking_date'].' '.$data['start_time'], config('app.timezone'));
            $end = Carbon::createFromFormat('Y-m-d H:i', $data['booking_date'].' '.$data['end_time'], config('app.timezone'));
            $now = now(config('app.timezone'));

            if ($end->lessThanOrEqualTo($start)) {
                throw ValidationException::withMessages(['end_time' => 'Jam selesai harus setelah jam mulai.']);
            }

            if ($start->lessThan($now)) {
                throw ValidationException::withMessages(['booking_date' => 'Waktu peminjaman tidak boleh berada di masa lalu.']);
            }

            if ($lockedRoom->minimum_notice_hours && $start->lt($now->copy()->addHours($lockedRoom->minimum_notice_hours))) {
                throw ValidationException::withMessages([
                    'booking_date' => 'Pengajuan untuk ruangan ini harus dilakukan minimal '.$lockedRoom->minimum_notice_hours.' jam sebelumnya.',
                ]);
            }

            if ($lockedRoom->capacity && (int) $data['participants'] > $lockedRoom->capacity) {
                throw ValidationException::withMessages(['participants' => 'Jumlah peserta melebihi kapasitas ruangan ('.$lockedRoom->capacity.' orang).']);
            }

            if ($lockedRoom->minimum_participants && (int) $data['participants'] < $lockedRoom->minimum_participants) {
                throw ValidationException::withMessages(['participants' => 'Ruangan ini membutuhkan minimal '.$lockedRoom->minimum_participants.' peserta.']);
            }

            if ($lockedRoom->maximum_duration_minutes && $start->diffInMinutes($end) > $lockedRoom->maximum_duration_minutes) {
                throw ValidationException::withMessages(['end_time' => 'Durasi peminjaman melebihi batas maksimal ruangan.']);
            }

            $conflict = Booking::query()
                ->where('room_id', $lockedRoom->id)
                ->whereDate('booking_date', $data['booking_date'])
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Slot waktu ini sudah memiliki pengajuan aktif. Silakan pilih jam lain.',
                ]);
            }

            return Booking::query()->create([
                ...$data,
                'booking_code' => $this->newCode(),
                'user_id' => $user->id,
                'room_id' => $lockedRoom->id,
                'status' => 'pending',
            ]);
        }, attempts: 3);
    }

    public function hasConflict(Booking $booking): bool
    {
        return Booking::query()
            ->where('room_id', $booking->room_id)
            ->whereDate('booking_date', $booking->booking_date)
            ->whereIn('status', ['pending', 'approved'])
            ->where('id', '!=', $booking->id)
            ->where('start_time', '<', $booking->end_time)
            ->where('end_time', '>', $booking->start_time)
            ->exists();
    }

    private function newCode(): string
    {
        do {
            $code = 'SVKS-'.now()->format('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
