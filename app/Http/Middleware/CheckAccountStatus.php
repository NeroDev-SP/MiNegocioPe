<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Si no hay usuario autenticado, continuar
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // 2. Si es Admin, exento de validaciones de tienda y baneos por ahora (opcionalmente se puede banear admin)
        // La regla dice: Admin exento, responde a banned_at? "El Admin solo responde a banned_at"
        // OK: Admin -> check banned_at -> ok? -> continue. Store check ignored.

        // Validar Baneo de Usuario (Aplica a todos, incluido Admin si se desea, o solo users)
        // Regla usuario: "El Admin solo responde a banned_at" -> entonces verificamos banned_at para todos.
        if ($user->banned_at) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Tu cuenta ha sido suspendida por el administrador.',
            ]);
        }

        // Si es Admin, saltar validación de tienda
        if ($user->role === 'admin') {
            return $next($request);
        }

        // 3. Validar Tienda (Solo para Non-Admins con tienda)
        if ($user->store && !$user->store->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Tu tienda ha sido desactivada por el administrador.',
            ]);
        }

        return $next($request);
    }
}
