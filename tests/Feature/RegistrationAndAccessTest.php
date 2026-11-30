<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_student_account_only(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Mahasiswa Uji',
            'email' => 'uji@example.test',
            'nim_nip' => 'G64000000',
            'faculty_unit' => 'Sekolah Vokasi',
            'phone' => '081234567890',
            'password' => 'password12345',
            'password_confirmation' => 'password12345',
        ]);

        $response->assertRedirect(route('account.bookings'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'uji@example.test', 'role' => 'student']);
    }

    public function test_regular_user_cannot_open_admin_dashboard(): void
    {
        $user = User::query()->create([
            'name' => 'Mahasiswa', 'email' => 'student@example.test', 'role' => 'student',
            'password' => 'password12345',
        ]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_guest_is_redirected_from_account_page(): void
    {
        $this->get('/akun/peminjaman')->assertRedirect(route('login'));
    }
}
