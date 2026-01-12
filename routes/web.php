<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicKamarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;


use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KamarController; 
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;



/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicKamarController::class,'index'])->name('home');
Route::get('/kamar/{id}', [PublicKamarController::class,'show'])->name('kamar.show');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('login.process');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'processRegister'])->name('register.process');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])
->prefix('admin')
->name('admin.')
->group(function(){

    Route::get('/dashboard',[AdminDashboardController::class,'index'])->name('dashboard');

    Route::resource('kamar', KamarController::class);
    Route::resource('user', UserController::class);
    Route::resource('booking', AdminBookingController::class);

    Route::get('/payments',[AdminPaymentController::class,'index'])->name('payment.index');
    Route::get('/payments/{id}/{action}',[AdminPaymentController::class,'verify'])
        ->whereIn('action',['approve','reject'])
        ->name('payment.verify');
});

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:user'])->group(function(){

    Route::get('/my-booking',[BookingController::class,'myBookings'])
        ->name('my.booking');

    Route::get('/my-booking/cancel/{id}',[BookingController::class,'cancel'])
        ->name('booking.cancel');

    Route::get('/booking/{id}',[BookingController::class,'create'])
        ->name('booking.create');

    Route::post('/booking',[BookingController::class,'store'])
        ->name('booking.store');

    Route::get('/payment/upload/{id}',[PaymentController::class,'upload'])
        ->name('payment.upload');

    Route::post('/payment/store',[PaymentController::class,'store'])
        ->name('payment.store');
});
