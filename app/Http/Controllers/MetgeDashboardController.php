<?php

namespace App\Http\Controllers;

use App\Models\Publicacio;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MetgeDashboardController extends Controller
{
    public function index(): View
    {
        $usuari = Auth::guard('usuari')->user();

        return view('metge.dashboard', [
            'usuari' => $usuari,
            'metge' => $usuari->metge,
            'publicacionsRecents' => Publicacio::orderByDesc('any')->take(5)->get(),
        ]);
    }
}
