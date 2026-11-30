<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'nim_nip', 'faculty_unit', 'phone', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviewedBookings()
    {
        return $this->hasMany(Booking::class, 'reviewed_by');
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'operator'], true);
    }
}
