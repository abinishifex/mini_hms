<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CardStoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('doctors', DoctorController::class)->except(['show']);

Route::resource('patients', PatientController::class)->except(['show']);

Route::resource('appointments', AppointmentController::class)->except(['show']);

// ── Patient Card & Card Story ──────────────────────────────────────
Route::get('/cards',                              [CardStoryController::class, 'index'])             ->name('cards.index');
Route::get('/cards/create',                       [CardStoryController::class, 'create'])            ->name('cards.create');
Route::post('/cards',                             [CardStoryController::class, 'store'])             ->name('cards.store');
Route::get('/cards/patient/{patient}',            [CardStoryController::class, 'showPatientHistory'])->name('cards.patient.history');
Route::patch('/cards/{cardStory}/status',         [CardStoryController::class, 'updateStatus'])      ->name('cards.updateStatus');
