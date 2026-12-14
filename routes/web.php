<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('doctors', DoctorController::class)->except(['show']);

Route::resource('patients', PatientController::class)->except(['show']);

Route::resource('appointments', AppointmentController::class)->except(['show']);
