<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/modules', 'modules')->name('modules');
Route::view('/sensors', 'sensors')->name('sensors');
Route::view('/activity', 'activity')->name('activity');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        return match ($user?->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'researcher' => redirect()->route('researcher.dashboard'),
            default => redirect()->route('farmer.dashboard'),
        };
    })->name('dashboard');

    Route::view('/admin/dashboard', 'dashboard')->middleware('role:admin')->name('admin.dashboard');
    Route::view('/researcher/dashboard', 'dashboard')->middleware('role:researcher')->name('researcher.dashboard');
    Route::view('/farmer/dashboard', 'dashboard')->middleware('role:farmer')->name('farmer.dashboard');

    Route::view('/reports', 'reports')->middleware('role:admin,researcher,farmer')->name('reports');
    Route::view('/reports/print', 'reports-print')->middleware('role:admin,researcher,farmer')->name('reports.print');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
