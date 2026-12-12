<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacientController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:admin')->group(function () {
    Route::get('/menu', function () {
        return view('menu', ['admin' => Auth::guard('admin')->user()]);
    })->name('menu');

    Route::resource('pacient', PacientController::class);
    Route::resource('admin', AdministradorController::class);
});

Route::middleware(['auth:usuari', 'rol:metge'])->group(function () {
    Route::get('/metge', function () {
        return view('metgeMenu', ['usuari' => Auth::guard('usuari')->user()]);
    })->name('metge.menu');
});

Route::middleware(['auth:usuari', 'rol:familia'])->group(function () {
    Route::get('/familia', function () {
        return view('familiaMenu', ['usuari' => Auth::guard('usuari')->user()]);
    })->name('familia.menu');
});
