<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('rooms', \App\Http\Controllers\RoomController::class)->only(['index','create','store','destroy']);
Route::resource('bookings', \App\Http\Controllers\BookingController::class)->only(['index','create','store','destroy']);
