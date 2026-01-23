<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Surat Masuk Routes
    Route::resource('surat-masuk', \App\Http\Controllers\SuratMasukController::class);
    Route::get('surat-masuk/{id}/print-disposisi', [\App\Http\Controllers\SuratMasukController::class, 'printDisposisi'])->name('surat-masuk.print-disposisi');
    
    // Surat Keluar Routes
    Route::resource('surat-keluar', \App\Http\Controllers\SuratKeluarController::class);
    
    // Arsip Route
    Route::get('/arsip', [\App\Http\Controllers\ArsipController::class, 'index'])->name('arsip.index');
});
