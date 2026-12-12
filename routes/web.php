<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentPreController;
use App\Http\Controllers\FamiliaController;
use App\Http\Controllers\FotoPreController;
use App\Http\Controllers\MetgeController;
use App\Http\Controllers\PacientController;
use App\Http\Controllers\PresentacioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('menu', ['admin' => Auth::guard('admin')->user()]);
    })->name('menu');

    Route::resource('pacients', PacientController::class);
    Route::resource('administradors', AdministradorController::class);

    Route::resource('metges', MetgeController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::patch('metges/{metge}/toggle-actiu', [MetgeController::class, 'toggleActiu'])->name('metges.toggle-actiu');

    Route::resource('families', FamiliaController::class)
        ->only(['index', 'create', 'store', 'edit', 'update'])
        ->parameters(['families' => 'familia']);
    Route::patch('families/{familia}/toggle-actiu', [FamiliaController::class, 'toggleActiu'])->name('families.toggle-actiu');

    Route::resource('presentacions', PresentacioController::class)
        ->parameters(['presentacions' => 'presentacio']);
    Route::post('presentacions/{presentacio}/documents', [DocumentPreController::class, 'store'])->name('presentacions.documents.store');
    Route::delete('documents-pre/{documentPre}', [DocumentPreController::class, 'destroy'])->name('documents-pre.destroy');
    Route::post('presentacions/{presentacio}/fotos', [FotoPreController::class, 'store'])->name('presentacions.fotos.store');
    Route::delete('fotos-pre/{fotoPre}', [FotoPreController::class, 'destroy'])->name('fotos-pre.destroy');
});

// Descarga de documentos y fotos de presentaciones: admin o médico (aquí se
// decide si ve el archivo o el aviso de "reservado al Comité de Expertos").
Route::middleware('auth:admin,usuari')->group(function () {
    Route::get('documents-pre/{documentPre}/download', [DocumentPreController::class, 'download'])->name('documents-pre.download');
    Route::get('fotos-pre/{fotoPre}/download', [FotoPreController::class, 'download'])->name('fotos-pre.download');
});

Route::middleware(['auth:usuari', 'rol:metge'])->group(function () {
    Route::get('/metge', function () {
        return view('metgeMenu', ['usuari' => Auth::guard('usuari')->user()]);
    })->name('metge.menu');

    Route::get('/metge/presentacions', [PresentacioController::class, 'llistatMetge'])->name('metge.presentacions.index');
});

Route::middleware(['auth:usuari', 'rol:familia'])->group(function () {
    Route::get('/familia', function () {
        return view('familiaMenu', ['usuari' => Auth::guard('usuari')->user()]);
    })->name('familia.menu');
});
