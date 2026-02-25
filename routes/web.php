<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

Route::get('/', [AttendanceController::class, 'index']);

Route::post('/check-in/{id}', [AttendanceController::class, 'checkIn']);
Route::post('/check-out/{id}', [AttendanceController::class, 'checkOut']);