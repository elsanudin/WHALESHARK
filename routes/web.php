<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\RegistrasiController;

Route::get('/', function () {
    return view('welcome');
    });
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/statistik', [HomeController::class, 'index']);
    Route::get('/antrian', [KapalController::class, 'public']);
    Route::get('/kalender', [KalenderController::class, 'index']);

    Route::get('/registrasi/{pangkalan}/{token}', [RegistrasiController::class, 'loginQR']);
    Route::get('/registrasi/{pangkalan}', [RegistrasiController::class, 'form']);
    Route::get('/registrasi/{pangkalan}', [RegistrasiController::class, 'index']);
    // Route::get('/registrasi/{pangkalan}', [RegistrasiController::class, 'create']);
    Route::post('/registrasi/store', [RegistrasiController::class, 'store']);
    
    Route::middleware(['auth'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::resource('/kapal', KapalController::class);
        });
        
        Route::get('/dashboard', function () {
            return view('dashboard');
            })->middleware(['auth', 'verified'])->name('dashboard');
            
            Route::middleware('auth')->group(function () {
                Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
