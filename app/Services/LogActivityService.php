<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class LogActivityService
{
    /**
     * Registra una acción en el log de auditoría.
     *
     * ÚNICO responsable de registrar auditoría.
     * Se llama SOLO desde listeners y servicios finales.
     */
    public static function log(
        Store $store,
        string $action,
        Model $subject,
        ?User $user = null,
        array $metadata = []
    ): void {
        ActivityLog::create([
            'store_id' => $store->id,
            'user_id' => $user?->id ?? auth()->id(),
            'subject_type' => get_class($subject),
            'subject_id' => $subject->id,
            'action' => $action,
            'metadata' => $metadata,
        ]);
    }
}
