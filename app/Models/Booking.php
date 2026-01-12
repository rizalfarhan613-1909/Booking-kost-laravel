<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'booking_code',
        'user_id',
        'room_id',
        'check_in',
        'check_out',
        'duration_months',
        'total_price',
        'status',
        'notes',
        'payment_status'
    ];

    public $timestamps = false;

    protected $casts = [
        'check_in'  => 'date',
        'check_out' => 'date',
        'created_at'=> 'datetime'
    ];

    /* ================= RELATION ================= */

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function room()
    {
        return $this->belongsTo(KostRoom::class,'room_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class,'booking_id');
    }

    /* ================= ADMIN QUERY ================= */

    public static function getAllBookings()
    {
        return DB::table('bookings as b')
            ->select(
                'b.id',
                'b.booking_code',
                'u.full_name as user_name',
                'r.room_name as kost_name',
                'b.check_in',
                'b.check_out',
                'b.duration_months',
                'b.total_price',
                'b.status',
                DB::raw("COALESCE(p.status, 'unpaid') as payment_status"),
                'b.created_at'
            )
            ->join('users as u','b.user_id','=','u.id')
            ->join('kost_rooms as r','b.room_id','=','r.id')
            ->leftJoin('payments as p','p.booking_id','=','b.id')
            ->where('u.role','user')
            ->orderByDesc('b.created_at')
            ->get();
    }

    public static function getBookingById($id)
    {
        return DB::table('bookings as b')
            ->select('b.*',DB::raw("COALESCE(p.status,'unpaid') as payment_status"))
            ->leftJoin('payments as p','b.id','=','p.booking_id')
            ->where('b.id',$id)
            ->first();
    }

    public static function updateStatus($id,$status)
    {
        return self::where('id',$id)->update(['status'=>$status]);
    }

    public static function deleteBooking($id)
    {
        return self::destroy($id);
    }

    /* ================= USER QUERY ================= */

    public static function getBookingsByUser($userId)
    {
        return DB::table('bookings as b')
            ->select(
                'b.id',
                'b.booking_code',
                'r.room_name',
                'b.check_in',
                'b.check_out',
                'b.duration_months',
                'b.total_price',
                'b.status',
                DB::raw("COALESCE(p.status,'unpaid') as payment_status")
            )
            ->join('kost_rooms as r','b.room_id','=','r.id')
            ->leftJoin('payments as p','b.id','=','p.booking_id')
            ->where('b.user_id',$userId)
            ->orderByDesc('b.created_at')
            ->get();
    }
}
