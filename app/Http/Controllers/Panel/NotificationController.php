<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\NotificationSent;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Constructor: solo owner puede ver notificaciones.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->user()->role !== 'owner') {
                abort(403, 'Solo el propietario puede ver las notificaciones.');
            }
            return $next($request);
        });
    }

    /**
     * Muestra el historial de notificaciones.
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $notifications = NotificationSent::where('store_id', $store->id)
            ->latest('sent_at')
            ->paginate(20);

        return view('panel.notifications.index', compact('notifications'));
    }
}

