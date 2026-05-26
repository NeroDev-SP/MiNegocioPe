<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view("auth.login");
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            "email" => ["required", "email"],
            "password" => ["required"],
        ]);

        if (Auth::attempt($credentials, $request->boolean("remember"))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 🔹 Bloqueo de usuarios
            if ($user->banned_at) {
                Auth::guard("web")->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    "email" =>
                        "Su cuenta ha sido bloqueada. Contacte a soporte.",
                ]);
            }

            if ($user->role === "admin") {
                return redirect()->route("admin.dashboard");
            }

            if ($user->role === "owner" || $user->role === "tienda") {
                return redirect()->route("panel.dashboard");
            }

            return redirect()->route("home");
        }

        return back()
            ->withErrors([
                "email" => trans("auth.failed"),
            ])
            ->onlyInput("email");
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // 1. Cerrar sesión
        Auth::guard("web")->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // 2. Redirigir a la home
        return redirect()->route("home");
    }
}
