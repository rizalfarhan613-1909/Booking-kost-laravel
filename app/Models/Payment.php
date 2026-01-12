<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'booking_id',
        'amount',
        'method',
        'receipt',
        'status',
        'payment_date'
    ];

    public $timestamps = true;
    /* ================= RELATION ================= */

    public function booking()
    {
        return $this->belongsTo(Booking::class,'booking_id');
    }

    /* ================= USER ================= */

    public static function createPayment($data)
    {
        return self::create([
            'booking_id'   => $data['booking_id'],
            'amount'       => $data['amount'],
            'method'       => $data['method'],
            'receipt'      => $data['receipt'] ?? null,
            'status'       => 'unpaid',
            'payment_date' => now()
        ]);
    }

    /* ================= ADMIN ================= */

    public static function getAllPayments()
    {
        return DB::table('payments as p')
            ->select(
                'p.*',
                'b.booking_code',
                'b.status as booking_status',
                'u.full_name as user_name'
            )
            ->join('bookings as b','p.booking_id','=','b.id')
            ->join('users as u','b.user_id','=','u.id')
            ->orderByDesc('p.created_at')
            ->get();
    }

    public static function getById($id)
    {
        return self::findOrFail($id);
    }

    public static function updateStatus($id,$status)
    {
        return self::where('id',$id)->update(['status'=>$status]);
    }

    public static function getAllPaymentsWithRelation()
    {
        return self::with(['booking.user'])
            ->orderByDesc('created_at')
            ->get();
    }

}
