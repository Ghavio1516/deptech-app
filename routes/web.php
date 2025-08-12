<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\StudentExtracurricularController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::get('/', fn()=>redirect()->route('students.index'));
require __DIR__.'/auth.php';

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function() {
    Route::get('/dashboard', function () {
        return view('dashboard'); 
    })->name('dashboard');
    

    // Admin Profile & Password
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');

    // Students CRUD
    Route::resource('students', StudentController::class);
    Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');

    // Extracurriculars CRUD
    Route::resource('extracurriculars', ExtracurricularController::class)->except(['show']); // CRUD untuk ekstrakurikuler

    // Route untuk Create dan Store Ekstrakurikuler
    Route::get('extracurriculars/create', [ExtracurricularController::class, 'create'])->name('extracurriculars.create');
    Route::post('extracurriculars', [ExtracurricularController::class, 'store'])->name('extracurriculars.store');
    
    Route::get('extracurriculars/{extracurricular}/edit', [ExtracurricularController::class, 'edit'])->name('extracurriculars.edit');
    Route::put('extracurriculars/{extracurricular}', [ExtracurricularController::class, 'update'])->name('extracurriculars.update');

    // Attach/Detach extracurricular to student
    Route::get('students/{student}/extras', [StudentExtracurricularController::class, 'create'])->name('students.extras.create');
    Route::post('students/{student}/extras', [StudentExtracurricularController::class, 'store'])->name('students.extras.store');
    Route::delete('students/{student}/extras/{extracurricular}', [StudentExtracurricularController::class, 'destroy'])->name('students.extras.destroy');



});

