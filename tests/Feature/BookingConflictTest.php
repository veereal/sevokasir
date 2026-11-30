<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingConflictTest extends TestCase
{
    use RefreshDatabase;

    public function test_overlapping_active_request_is_rejected(): void
    {
        $user = User::query()->create([
            'name' => 'Mahasiswa', 'email' => 'student@example.test', 'role' => 'student',
            'password' => 'password12345', 'phone' => '081234567890',
        ]);
        $room = Room::query()->create([
            'name' => 'Ruang Test', 'slug' => 'ruang-test', 'category' => 'Meeting Room',
            'building' => 'Gedung Test', 'capacity' => 30, 'is_active' => true,
            'is_bookable' => true,
        ]);
        Booking::query()->create([
            'booking_code' => 'SVKS-TEST-001', 'user_id' => $user->id, 'room_id' => $room->id,
            'activity_title' => 'Rapat pertama', 'activity_description' => 'Deskripsi',
            'applicant_type' => 'mahasiswa', 'participants' => 10, 'pic_name' => 'PIC',
            'pic_phone' => '081234567890', 'booking_date' => now()->addDays(4)->toDateString(),
            'start_time' => '09:00', 'end_time' => '11:00', 'status' => 'pending',
        ]);

        $this->actingAs($user)->post('/ruangan/ruang-test/ajukan', [
            'activity_title' => 'Rapat kedua', 'activity_description' => 'Deskripsi kedua',
            'applicant_type' => 'mahasiswa', 'participants' => 8, 'pic_name' => 'PIC',
            'pic_phone' => '081234567890', 'booking_date' => now()->addDays(4)->toDateString(),
            'start_time' => '10:00', 'end_time' => '12:00', 'agree_rules' => '1',
        ])->assertSessionHasErrors('start_time');
    }
}
