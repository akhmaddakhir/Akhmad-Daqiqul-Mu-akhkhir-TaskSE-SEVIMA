<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

// CRUD Mata Kuliah
Route::get('/', [SubjectController::class, 'index'])->name('subjects.index');
Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
Route::get('/subjects/{id}', [SubjectController::class, 'show'])->name('subjects.show');
Route::get('/subjects/{id}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
Route::put('/subjects/{id}', [SubjectController::class, 'update'])->name('subjects.update');
Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

// Mahasiswa per Kelas
Route::get('/subjects/{id}/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/subjects/{id}/students', [StudentController::class, 'store'])->name('students.store');

// Pertemuan per Kelas
Route::get('/subjects/{id}/meetings/create', [MeetingController::class, 'create'])->name('meetings.create');
Route::post('/subjects/{id}/meetings', [MeetingController::class, 'store'])->name('meetings.store');
Route::get('/meetings/{id}', [MeetingController::class, 'show'])->name('meetings.show');

// Absensi
Route::post('/meetings/{id}/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
Route::get('/attendances/recap', [AttendanceController::class, 'recap'])->name('attendances.recap');
