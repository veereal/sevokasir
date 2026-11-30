<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'rooms' => Room::query()->where('is_active', true)->count(),
            'pending' => Booking::query()->where('status', 'pending')->count(),
            'approved' => Booking::query()->where('status', 'approved')->count(),
            'users' => User::query()->where('role', 'student')->count(),
        ];

        $latest = Booking::query()->with(['room', 'user'])->latest()->take(8)->get();
        $nextBookings = Booking::query()->with(['room', 'user'])
            ->where('status', 'approved')->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')->orderBy('start_time')->take(6)->get();

        return view('admin.dashboard', compact('stats', 'latest', 'nextBookings'));
    }
}
