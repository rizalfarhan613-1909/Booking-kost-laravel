<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\KostRoom;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Form booking
     */
    public function create($id)
    {
        $kamar = KostRoom::findOrFail($id);

        // Blok kamar tidak tersedia
        if ($kamar->status != 'available') {
            return redirect()->route('home')
                ->with('error','Kamar sudah tidak tersedia');
        }

        return view('booking.create', compact('kamar'));
    }

    /**
     * Simpan booking
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:kost_rooms,id',
            'check_in' => 'required|date',
            'duration_months' => 'required|integer|min:1'
        ]);

        $room = KostRoom::findOrFail($request->room_id);

        // Pastikan kamar masih available
        if ($room->status != 'available') {
            return back()->with('error','Kamar sudah tidak tersedia');
        }

        $checkIn  = Carbon::createFromFormat('Y-m-d', $request->check_in);
        $checkOut = $checkIn->copy()->addMonths((int)$request->duration_months);

        Booking::create([
            'booking_code'    => 'BK'.time(),
            'user_id'         => Auth::id(),
            'room_id'         => $room->id,
            'check_in'        => $checkIn->format('Y-m-d'),
            'check_out'       => $checkOut->format('Y-m-d'),
            'duration_months'=> (int)$request->duration_months,
            'notes'           => $request->notes,
            'total_price'     => $room->price_per_month * $request->duration_months,
            'status'          => 'pending',
            
        ]);

        return redirect()->route('my.booking')
            ->with('success','Booking berhasil dibuat');
    }

    /**
     * Booking user
     */
    public function myBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('booking.my_booking', compact('bookings'));
    }

    /**
     * Batalkan booking
     */
    public function cancel($id)
    {
        $booking = Booking::where('id',$id)
            ->where('user_id',Auth::id())
            ->firstOrFail();

        if ($booking->status == 'completed') {
            return back()->with('error','Booking sudah selesai');
        }

        $booking->update([
            'status' => 'cancelled'
        ]);

        return redirect()->route('my.booking')
            ->with('success','Booking berhasil dibatalkan');
    }
}
