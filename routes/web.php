<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SubjectController::class, 'index'])->name('subjects.index');

Route::get('/subjects/{id}', [SubjectController::class, 'show'])->name('subjects.show');

Route::post('/subjects/{id}/meetings', [MeetingController::class, 'store'])->name('meetings.store');

Route::get('/meetings/{id}', [MeetingController::class, 'show'])->name('meetings.show');

Route::post('/meetings/{id}/attendances', [AttendanceController::class, 'store'])->name('attendances.store');