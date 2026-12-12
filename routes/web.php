<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentPreController;
use App\Http\Controllers\FamiliaController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\FotoPreController;
use App\Http\Controllers\MetgeController;
use App\Http\Controllers\PacientController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PresentacioController;
use App\Http\Controllers\PublicacioController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\TrobadaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('forgot-password', [PasswordResetController::class, 'mostrarFormularioSolicitud'])->name('password.request');
Route::post('forgot-password', [PasswordResetController::class, 'enviarEnlace'])->name('password.email');
Route::get('reset-password/{token}', [PasswordResetController::class, 'mostrarFormularioReset'])->name('password.reset');
Route::post('reset-password', [PasswordResetController::class, 'restablecer'])->name('password.update');

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('menu');

    Route::resource('pacients', PacientController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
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

    Route::resource('trobades', TrobadaController::class)
        ->parameters(['trobades' => 'trobada']);
    Route::post('trobades/{trobada}/fotos', [FotoController::class, 'store'])->name('trobades.fotos.store');
    Route::delete('fotos/{foto}', [FotoController::class, 'destroy'])->name('fotos.destroy');

    Route::resource('solicituds', SolicitudController::class)->only(['index', 'update']);

    Route::resource('publicacions', PublicacioController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['publicacions' => 'publicacio']);
    Route::post('publicacions-enviar', [PublicacioController::class, 'enviar'])->name('publicacions.enviar');
});

// Descarga de documentos y fotos de presentaciones: admin o médico (aquí se
// decide si ve el archivo o el aviso de "reservado al Comité de Expertos").
Route::middleware('auth:admin,usuari')->group(function () {
    Route::get('documents-pre/{documentPre}/download', [DocumentPreController::class, 'download'])->name('documents-pre.download');
    Route::get('fotos-pre/{fotoPre}/download', [FotoPreController::class, 'download'])->name('fotos-pre.download');
});

// Fotos y PDF informativo de trobades: son datos personales de familias,
// nunca en el disco public. Basta con exigir sesión, admin o usuari.
Route::middleware('auth:admin,usuari')->group(function () {
    Route::get('trobades/{trobada}/pdf', [TrobadaController::class, 'downloadPdf'])->name('trobades.pdf.download');
    Route::get('fotos/{foto}/download', [FotoController::class, 'download'])->name('fotos.download');
});

Route::middleware(['auth:usuari', 'rol:metge'])->group(function () {
    Route::get('/metge', function () {
        return view('metge.menu', ['usuari' => Auth::guard('usuari')->user()]);
    })->name('metge.menu');

    Route::get('/metge/presentacions', [PresentacioController::class, 'llistatMetge'])->name('metge.presentacions.index');

    Route::get('/metge/publicacions', [PublicacioController::class, 'indexMetge'])->name('metge.publicacions.index');
});

Route::middleware(['auth:usuari', 'rol:familia'])->prefix('familia')->name('familia.')->group(function () {
    Route::get('/', function () {
        return view('familia.menu', ['usuari' => Auth::guard('usuari')->user()]);
    })->name('menu');

    Route::get('solicituds', [SolicitudController::class, 'indexFamilia'])->name('solicituds.index');
    Route::get('solicituds/create', [SolicitudController::class, 'createFamilia'])->name('solicituds.create');
    Route::post('solicituds', [SolicitudController::class, 'storeFamilia'])->name('solicituds.store');
});
