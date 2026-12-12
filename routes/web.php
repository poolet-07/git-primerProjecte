<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FamiliaController;
use App\Http\Controllers\MetgeController;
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

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('administradors', AdministradorController::class);

        Route::resource('metges', MetgeController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::patch('metges/{metge}/toggle-actiu', [MetgeController::class, 'toggleActiu'])->name('metges.toggle-actiu');

        Route::resource('families', FamiliaController::class)
            ->only(['index', 'create', 'store', 'edit', 'update'])
            ->parameters(['families' => 'familia']);
        Route::patch('families/{familia}/toggle-actiu', [FamiliaController::class, 'toggleActiu'])->name('families.toggle-actiu');
    });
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
