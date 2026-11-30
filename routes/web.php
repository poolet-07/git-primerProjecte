<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PacientController;
use App\Http\Controllers\AdministradorController;
use App\Http\Middleware\VerificarAdmin;


Route::get('/', function () {
        return view('login');
 });

Route::middleware([VerificarAdmin::class])->group(function () {
        Route::get('/menu', function () {
                return view('menu');
        })->name('menu');


        Route::resource('pacient', PacientController::class);
        Route::resource('admin', AdministradorController::class);
        Route::post('/logout', [AdministradorController::class, 'logout'])->name('logout');

});

Route::post('/login', [AdministradorController::class, 'login'])->name('login');
