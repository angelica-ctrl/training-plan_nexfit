<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\TrainingPlanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers.index');

Route::get('/profile', [ProfileController::class, 'create'])->name('profile.create');
Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('booking.confirmation');

Route::get('/training-plan', [TrainingPlanController::class, 'show'])->name('training-plan.show');
Route::post('/training-plan/generate', [TrainingPlanController::class, 'generate'])->name('training-plan.generate');
Route::post('/training-plan/regenerate', [TrainingPlanController::class, 'regenerate'])->name('training-plan.regenerate');

Route::get('/staff', [StaffDashboardController::class, 'index'])->name('staff.index');
Route::post('/staff/bookings/{booking}/conduct', [StaffDashboardController::class, 'markConducted'])->name('staff.bookings.conduct');
Route::delete('/staff/bookings/{booking}', [StaffDashboardController::class, 'destroyBooking'])->name('staff.bookings.destroy');
