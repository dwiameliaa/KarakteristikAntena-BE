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
Route::get('/kalkulator/history', [CalcController::class, 'history'])->name('calc.history');
Route::post('/kalkulator/clear', [CalcController::class, 'clear'])->name('kalkulator.clear');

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
    Route::get('/', [MeasurementController::class, 'index'])->name('measurements.index');
    Route::get('/create', function () { return view('measurements.create'); })->name('measurements.create');
    Route::post('/upload', [MeasurementController::class, 'upload'])->name('measurements.upload');
    Route::get('/{measurement}', [MeasurementController::class, 'show'])->name('measurements.show');

    // API route
    Route::get('/api/{measurement}/data', [MeasurementController::class, 'apiData'])->name('measurements.api');
});




