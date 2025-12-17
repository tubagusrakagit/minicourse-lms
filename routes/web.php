<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\User;         
use App\Models\Course;       
use App\Models\CourseModule;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan
Route::get('/', [PublicController::class, 'index'])->name('home');

// --- 1. ROUTE STUDENT ---
Route::middleware(['auth', 'role:student', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// --- 2. ROUTE ADMIN ---
// --- ROUTE ADMIN ---
Route::middleware(['auth', 'role:admin', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard', [ // <--- UBAH KE 'admin.dashboard'
            'totalStudents' => \App\Models\User::where('role', 'student')->count(),
            'totalCourses'  => \App\Models\Course::count(),
            'totalModules'  => \App\Models\CourseModule::count(),
            'recentUsers'   => \App\Models\User::where('role', 'student')->latest()->take(5)->get(),
            'recentCourses' => \App\Models\Course::with('teacher')->latest()->take(3)->get(),
        ]);
    })->name('dashboard');

    // Resource Routes
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
    Route::resource('courses.modules', \App\Http\Controllers\Admin\CourseModuleController::class)->shallow();
});

// --- TAMBAHKAN BAGIAN INI (Route Profile Bawaan Breeze) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// -----------------------------------------------------------

require __DIR__.'/auth.php';