<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Services\Operations\SystemMetricsService;
use Illuminate\Http\Request;

/**
 * System Controller
 * 
 * Vista administrativa de métricas del sistema.
 * Solo accesible para owners (puede extenderse a admin global).
 */
class SystemController extends Controller
{
    /**
     * Constructor: solo owner puede acceder.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->user()->role !== 'owner') {
                abort(403, 'Solo el propietario puede acceder a las métricas del sistema.');
            }
            return $next($request);
        });
    }

    /**
     * Muestra las métricas del sistema.
     */
    public function index(Request $request)
    {
        $metrics = SystemMetricsService::getMetrics();

        return view('panel.system.index', compact('metrics'));
    }
}
