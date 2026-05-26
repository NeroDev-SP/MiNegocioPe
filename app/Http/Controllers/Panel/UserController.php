<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Constructor: solo owner puede gestionar usuarios.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->user()->role !== 'owner') {
                abort(403, 'Solo el propietario puede gestionar usuarios.');
            }
            return $next($request);
        });
    }

    /**
     * Lista todos los usuarios de la tienda.
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $users = User::where('store_id', $store->id)
            ->latest()
            ->get();

        return view('panel.users.index', compact('users'));
    }
}

