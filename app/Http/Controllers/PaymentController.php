<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function upload()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed', 'booked'])
            ->get();

        return view('payment.upload', compact('bookings'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required',
            'amount' => 'required|numeric',
            'method' => 'required'
        ]);

        $data = $request->all();

        if ($request->hasFile('receipt')) {
            $file = $request->file('receipt');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('payments', $name, 'public');
            $data['receipt'] = $name;
        }

        Payment::create($data);

        return redirect()->route('my.booking')
            ->with('success', 'Pembayaran berhasil dikirim');
    }
}
