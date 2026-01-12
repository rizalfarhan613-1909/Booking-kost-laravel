<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Daftar pembayaran
     */
    public function index()
    {
        $payments = Payment::with(['booking.user'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.payment.index', compact('payments'));
    }

    /**
     * Verifikasi pembayaran
     * approve | reject
     */
    public function verify($id, $action)
    {
        if(!in_array($action,['approve','reject'])){
            abort(404);
        }

        $payment = Payment::find($id);

        if (!$payment) {
            return redirect()
                ->route('admin.payment.index')
                ->with('error', 'Data pembayaran tidak ditemukan');
        }

        DB::transaction(function () use ($payment, $action) {

            if ($action === 'approve') {

                $payment->update(['status' => 'paid']);

                Booking::where('id', $payment->booking_id)
                    ->update(['status' => 'completed']);

            } else {

                $payment->update(['status' => 'refunded']);

                Booking::where('id', $payment->booking_id)
                    ->update(['status' => 'cancelled']);
            }
        });

        return redirect()
            ->route('admin.payment.index')
            ->with('success', 'Status pembayaran berhasil diperbarui');
    }
}
