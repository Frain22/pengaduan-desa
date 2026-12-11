<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lacak', [HomeController::class, 'track'])->name('track');

// ---------- Sudah login ----------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return $request->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('complaints.index');
    })->name('dashboard');

    // Warga
    Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/pengaduan/buat', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/pengaduan/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');

    // Admin
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');

        Route::get('/pengaduan', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/pengaduan/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::put('/pengaduan/{complaint}', [AdminComplaintController::class, 'update'])->name('complaints.update');
        Route::delete('/pengaduan/{complaint}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');

        Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });
});
