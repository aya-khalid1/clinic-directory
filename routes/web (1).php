<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClinicController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/clinics', [ClinicController::class, 'index'])->name('clinics.index');
// Read & Create (Member C: أضيفي edit, update, destroy للقائمة)
Route::resource('doctors', DoctorController::class)->only(['index', 'create', 'store', 'show']);

Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
Route::post('/doctors/{doctor}/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
