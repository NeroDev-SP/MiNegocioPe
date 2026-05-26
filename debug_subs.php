<?php

use App\Models\Store;
use App\Models\Subscription;

$store = Store::where('slug', 'josmia')->first();

if (!$store) {
    echo "Tienda 'josmia' no encontrada.\n";
    exit;
}

echo "Tienda: " . $store->name . " (ID: " . $store->id . ")\n";
echo "Plan (via relación directa): " . ($store->plan ? $store->plan->name : 'NULL') . "\n";

echo "\n--- Historial de Suscripciones ---\n";
foreach ($store->orders as $order) { // No relation for all subs? accessing table directly
}
$subs = Subscription::where('store_id', $store->id)->orderBy('id', 'desc')->get();

foreach ($subs as $sub) {
    echo "ID: " . $sub->id . " | Status: " . $sub->status->value . " | PlanID: " . $sub->plan_id . "\n";
    echo "Active: " . ($sub->is_active ? 'Yes' : 'No') . "\n";
    echo "Metadata: " . json_encode($sub->metadata) . "\n";
    echo "Limits Snapshot: " . json_encode($sub->limits_snapshot) . "\n";
    echo "Plan Snapshot (Method): " . json_encode($sub->getPlanSnapshot()) . "\n";
    echo "---------------------------------------------------\n";
}

echo "\n--- Suscripción 'Actual' (Store::subscription) ---\n";
$currentSub = $store->subscription;
if ($currentSub) {
    echo "ID: " . $currentSub->id . "\n";
    echo "Snapshot Name: " . ($currentSub->getPlanSnapshot()['name'] ?? 'MISSING') . "\n";
} else {
    echo "NULL\n";
}
