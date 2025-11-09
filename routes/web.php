<?php

use App\Exports\RekapRapatExport;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\RapatController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// admin routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('register', [RegisteredUserController::class, 'create'])
            ->name('register');
        Route::post('register', [RegisteredUserController::class, 'store']);
        Route::resource('rapat', RapatController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::patch('/rapat/{rapat}/toggle-status', [RapatController::class, 'toggleStatus'])->name('rapat.toggleStatus');
        Route::get('/rapat/{rapat}/export', [RapatController::class, 'export'])->name('rapat.export');
    });
});
//export rekap rapat

// public routes absen
Route::get('/rapat/{rapat}/absen', [AbsensiController::class, 'create'])->name('absen.create');
Route::post('/absen', [AbsensiController::class, 'store'])->name('absen.store');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/404', function () {
    abort(404);
});

//profil admin
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
