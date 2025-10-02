<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Cerrar sesión completamente del sistema y redirigir a la página principal
     */
    public function logout()
    {
        // Cerrar sesión de Laravel
        Auth::logout();
        
        // Limpiar todas las sesiones
        session()->flush();
        session()->regenerate();
        
        // Limpiar cookies de autenticación
        if (request()->hasCookie('laravel_session')) {
            cookie()->queue(cookie()->forget('laravel_session'));
        }
        
        // Limpiar caché de usuario
        cache()->forget('user_' . Auth::id());
        
        // Redirigir a la página principal del sistema
        return redirect('http://127.0.0.1:8000/')->with('message', 'Sesión cerrada exitosamente');
    }
}
