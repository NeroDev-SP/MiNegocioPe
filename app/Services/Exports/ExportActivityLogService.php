<?php

namespace App\Services\Exports;

use App\Models\ActivityLog;
use App\Models\Store;

class ExportActivityLogService
{
    /**
     * Prepara los datos de actividad/auditoría para exportar (CSV).
     * Solo prepara datos, no genera el archivo.
     */
    public static function rows(Store $store): array
    {
        return ActivityLog::where('store_id', $store->id)
            ->orderBy('created_at')
            ->with(['user'])
            ->get()
            ->map(fn ($activity) => [
                'date' => $activity->created_at->toDateString(),
                'time' => $activity->created_at->toTimeString(),
                'action' => $activity->action,
                'user' => $activity->user?->name ?? 'Sistema',
                'subject_type' => class_basename($activity->subject_type),
                'subject_id' => $activity->subject_id,
                'metadata' => json_encode($activity->metadata ?? [], JSON_UNESCAPED_UNICODE),
            ])
            ->toArray();
    }
}

