<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MeasurementController;
use App\Http\Controllers\CalcController;

// ===================== PUBLIC (BISA TANPA LOGIN) =====================
Route::get('/', function () {
    return view('welcome');   // halaman utama BUKAN auth
});

// halaman publik
Route::view('/kalkulator', 'kalkulator');
Route::post('/kalkulator/save', [CalcController::class, 'save'])->name('calc.save');

Route::prefix('kalkulator')->middleware('auth')->group(function () {
    Route::get('/history', [CalcController::class, 'history'])->name('calc.history');

    Route::delete('/{id}', [CalcController::class, 'destroy'])
        ->name('calc.destroy');
});

Route::view('/tentang', 'tentang');

// AUTH PAGES (guest only)
Route::get('/login', [AuthController::class, 'loginPage'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'loginStore']);

Route::get('/register', [AuthController::class, 'registerPage'])
    ->middleware('guest');

Route::post('/register', [AuthController::class, 'registerStore']);

// LOGOUT (auth only)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

Route::prefix('measurements')->middleware('auth')->group(function () {

    // Halaman riwayat
    Route::get('/', [MeasurementController::class, 'index'])->name('measurements.index');

    // Upload Excel
    Route::post('/store', [MeasurementController::class, 'store'])->name('measurements.store');

    Route::get('/{id}', [MeasurementController::class, 'show'])
        ->name('measurements.show');

    Route::get('/api/{id}', [MeasurementController::class, 'api'])
        ->name('measurements.api');

    Route::delete('/{id}', [MeasurementController::class, 'destroy'])
        ->name('measurements.destroy');

});
