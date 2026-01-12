<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KostRoom;
use App\Models\User;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data
        $totalKamar   = KostRoom::count();
        $totalUser    = User::where('role', 'user')->count();
        $totalBooking = Booking::count();
        $totalPending = Booking::where('status', 'pending')->count();

        // Aktivitas booking terbaru (PAKAI ELOQUENT RELATION)
        $recentBookings = Booking::with(['user', 'room'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalKamar',
            'totalUser',
            'totalBooking',
            'totalPending',
            'recentBookings'
        ));
    }
}
