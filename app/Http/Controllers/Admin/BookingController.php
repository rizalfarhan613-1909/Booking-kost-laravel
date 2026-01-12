<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Daftar booking admin
     */
    public function index()
    {
        $bookings = Booking::with(['user','room','payment'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.booking.index', compact('bookings'));
    }

    /**
     * Form create
     */
    public function create()
    {
        return view('admin.booking.create');
    }

    /**
     * Simpan booking
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_code' => 'required',
            'user_id' => 'required',
            'room_id' => 'required',
            'check_in' => 'required|date',
            'check_out' => 'required|date',
            'duration_months' => 'required|numeric',
            'total_price' => 'required|numeric',
            'notes' => 'nullable'
        ]);

        $data['status'] = 'pending';

        Booking::create($data);

        return redirect()
            ->route('admin.booking.index')
            ->with('success','Booking berhasil ditambahkan');
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        return view('admin.booking.edit', compact('booking'));
    }

    /**
     * Update status
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        Booking::where('id',$id)
            ->update(['status'=>$request->status]);

        return redirect()
            ->route('admin.booking.index')
            ->with('success','Status booking berhasil diperbarui');
    }

    /**
     * Hapus booking
     */
    public function destroy($id)
    {
        Booking::destroy($id);

        return redirect()
            ->route('admin.booking.index')
            ->with('success','Booking berhasil dihapus');
    }

    /**
     * Booking user
     */
    public function myBookings()
    {
        $bookings = Booking::with(['room','payment'])
        ->where('user_id', Auth::id())
        ->orderByDesc('created_at')
        ->get();

        return view('booking.my_booking', compact('bookings'));
    }
}
