<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppointmentPublicController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AboutController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/doctors', [HomeController::class, 'doctors'])->name('public.doctors');
Route::get('/rooms', [HomeController::class, 'rooms'])->name('public.rooms');
Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::get('/appointment', [AppointmentPublicController::class, 'create'])->name('appointment.create');
Route::post('/appointment', [AppointmentPublicController::class, 'store'])->name('appointment.store');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::post('/login', function (Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/admin/doctors');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    });

    // Registration Routes
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware('auth')->post('/logout', function (Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Admin Routes (Protected)
Route::middleware('auth')->group(function () {
    // Doctor Management (Super Admin only)
    Route::resource('admin/doctors', DoctorController::class, ['as' => 'admin']);
    Route::patch('admin/doctors/{doctor}/toggle-status', [DoctorController::class, 'toggleStatus'])->name('admin.doctors.toggle-status');

    // Room Management (Super Admin only)
    Route::resource('admin/rooms', RoomController::class, ['as' => 'admin']);
    Route::patch('admin/rooms/{room}/toggle-status', [RoomController::class, 'toggleStatus'])->name('admin.rooms.toggle-status');

    // Appointment Management
    Route::resource('admin/appointments', AppointmentController::class, ['as' => 'admin']);
});
