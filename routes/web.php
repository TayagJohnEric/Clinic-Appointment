<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\DoctorDashboardController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'index'])->name('doctor.dashboard');