<?php

namespace App\Services\Onboarding;

use App\Events\OnboardingStepCompleted;
use App\Models\Store;
use App\Models\StoreOnboardingStep;
use Illuminate\Support\Facades\DB;

/**
 * Onboarding Service
 * 
 * Gestiona el progreso de onboarding de una tienda.
 * 
 * Pasos típicos:
 * - complete_store_data: Completar datos de la tienda (RUC, dirección)
 * - create_first_product: Crear primer producto
 * - create_first_order: Crear primera orden
 * - approve_payment: Aprobar pago
 * - issue_receipt: Emitir boleta
 * - send_receipt: Enviar boleta (WhatsApp/Email)
 */
class OnboardingService
{
    /**
     * Pasos válidos del onboarding.
     */
    public const STEPS = [
        'complete_store_data',
        'create_first_product',
        'create_first_order',
        'approve_payment',
        'issue_receipt',
        'send_receipt',
    ];

    /**
     * Marca un paso como completado.
     * 
     * Idempotente: si ya está completado, no hace nada.
     * 
     * @param Store $store Tienda
     * @param string $step Paso completado
     * @return StoreOnboardingStep Paso marcado como completado
     */
    public static function markCompleted(Store $store, string $step): StoreOnboardingStep
    {
        if (!in_array($step, self::STEPS, true)) {
            throw new \InvalidArgumentException("Paso de onboarding inválido: {$step}");
        }

        return DB::transaction(function () use ($store, $step) {
            $onboardingStep = StoreOnboardingStep::firstOrCreate(
                [
                    'store_id' => $store->id,
                    'step' => $step,
                ],
                [
                    'completed_at' => now(),
                ]
            );

            // Si ya estaba completado, no hacer nada más
            if ($onboardingStep->wasRecentlyCreated || $onboardingStep->completed_at === null) {
                $onboardingStep->update(['completed_at' => now()]);

                // Disparar evento
                event(new OnboardingStepCompleted($store, $step));
            }

            return $onboardingStep->fresh();
        });
    }

    /**
     * Obtiene el progreso de onboarding de una tienda.
     * 
     * @param Store $store Tienda
     * @return array Progreso con porcentaje y pasos completados
     */
    public static function getProgress(Store $store): array
    {
        $totalSteps = count(self::STEPS);
        
        $completedSteps = StoreOnboardingStep::where('store_id', $store->id)
            ->whereNotNull('completed_at')
            ->pluck('step')
            ->toArray();

        $completedCount = count($completedSteps);
        $percentage = $totalSteps > 0 ? round(($completedCount / $totalSteps) * 100, 2) : 0;

        $stepsStatus = [];
        foreach (self::STEPS as $step) {
            $stepsStatus[$step] = in_array($step, $completedSteps, true);
        }

        return [
            'percentage' => $percentage,
            'completed' => $completedCount,
            'total' => $totalSteps,
            'is_complete' => $percentage === 100.0,
            'steps' => $stepsStatus,
            'next_step' => self::getNextStep($completedSteps),
        ];
    }

    /**
     * Obtiene el siguiente paso pendiente.
     * 
     * @param array $completedSteps Pasos completados
     * @return string|null Siguiente paso o null si está completo
     */
    protected static function getNextStep(array $completedSteps): ?string
    {
        foreach (self::STEPS as $step) {
            if (!in_array($step, $completedSteps, true)) {
                return $step;
            }
        }

        return null; // Todo completado
    }
}

