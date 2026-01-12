<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'full_name',
        'phone',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /* ======================================================
     | RELATIONSHIP
     ====================================================== */

    // user -> booking
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    /* ======================================================
     | METHOD PENGGANTI PDO
     ====================================================== */

    /**
     * Ambil semua user
     */
    public static function getAllUsers()
    {
        return self::orderByDesc('created_at')->get();
    }

    /**
     * Ambil user by ID
     */
    public static function getUserById($id)
    {
        return self::findOrFail($id);
    }

    /**
     * Tambah user baru
     */
    public static function addUser($data)
    {
        return self::create([
            'username' => $data['username'],
            'email'    => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'full_name' => $data['full_name'],
            'phone'    => $data['phone'],
            'role'     => $data['role'],
        ]);
    }

    /**
     * Update user
     */
    public static function updateUser($id, $data)
    {
        return self::where('id', $id)->update($data);
    }

    /**
     * Hapus user
     */
    public static function deleteUser($id)
    {
        return self::destroy($id);
    }

    /**
     * Cari user by username
     */
    public static function findByUsername($username)
    {
        return self::where('username', $username)->first();
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
