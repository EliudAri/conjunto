<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectBasedOnPermissions
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Verificar si el usuario tiene permiso para el dashboard
        if ($user->can('dashboard')) {
            return redirect()->route('dashboard');
        }
        
        // Si no tiene permiso para dashboard, verificar otros permisos
        if ($user->can('propiedades.index')) {
            return redirect()->route('propiedades.index');
        }
        
        if ($user->can('propietarios.index')) {
            return redirect()->route('propietarios.index');
        }
        
        if ($user->can('payments.index')) {
            return redirect()->route('payments.index');
        }
        
        if ($user->can('usuarios.index')) {
            return redirect()->route('usuarios.index');
        }
        
        if ($user->can('roles.index')) {
            return redirect()->route('roles.index');
        }
        
        // Si no tiene ningún permiso, mostrar página de acceso denegado
        return redirect()->route('no-permissions');
    }
}
