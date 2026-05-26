<?php

use App\Jobs\ApplyPendingSubscriptionDowngrades;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Ejecutar diariamente a las 2 AM para aplicar downgrades pendientes
Schedule::job(new ApplyPendingSubscriptionDowngrades)
    ->dailyAt('02:00')
    ->name('apply-pending-subscription-downgrades')
    ->withoutOverlapping();

// Ejecutar diariamente a las 3 AM para generar facturas mensuales
Schedule::job(new \App\Jobs\GenerateMonthlySubscriptionInvoices)
    ->dailyAt('03:00')
    ->name('generate-monthly-subscription-invoices')
    ->withoutOverlapping();

// Ejecutar cada hora para evaluar estados de suscripciones (past_due, suspended)
Schedule::job(new \App\Jobs\EvaluateSubscriptionStatus)
    ->hourly()
    ->name('evaluate-subscription-status')
    ->withoutOverlapping();

// Ejecutar cada hora para evaluar y enviar notificaciones proactivas
Schedule::job(new \App\Jobs\EvaluateNotifications)
    ->hourly()
    ->name('evaluate-notifications')
    ->withoutOverlapping();
