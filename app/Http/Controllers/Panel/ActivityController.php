<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Constructor: solo owner puede ver actividad.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->user()->role !== 'owner') {
                abort(403, 'Solo el propietario puede ver el centro de actividad.');
            }
            return $next($request);
        });
    }

    /**
     * Muestra el centro de actividad.
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;

        $query = ActivityLog::forStore($store->id)
            ->with(['user'])
            ->latest();

        // Filtro por tipo/categoría
        if ($request->has('category') && $request->category !== 'all') {
            $categories = self::getCategoryFilters();
            if (isset($categories[$request->category])) {
                $query->whereIn('action', $categories[$request->category]);
            }
        }

        // Filtro por rango de fechas
        if ($request->has('days')) {
            $days = (int) $request->days;
            if ($days > 0 && $days <= 90) {
                $query->where('created_at', '>=', now()->subDays($days));
            }
        }

        $activities = $query->paginate(50);

        return view('panel.activity.index', compact('activities'));
    }

    /**
     * Obtiene las acciones agrupadas por categoría.
     */
    protected static function getCategoryFilters(): array
    {
        return [
            'billing' => [
                'subscription_invoice_created',
                'subscription_invoice_paid',
                'invoice_created',
                'invoice_paid',
            ],
            'receipts' => [
                'receipt_created',
                'receipt_issued',
                'receipt_delivered',
                'sunat_receipt_sent',
                'sunat_receipt_accepted',
                'sunat_receipt_rejected',
            ],
            'subscription' => [
                'subscription_created',
                'subscription_upgraded',
                'subscription_downgrade_scheduled',
                'subscription_downgrade_applied',
                'subscription_past_due',
                'subscription_suspended',
                'subscription_reactivated',
            ],
            'security' => [
                'plan_limit_exceeded',
                'rate_limit_exceeded',
            ],
        ];
    }
}
