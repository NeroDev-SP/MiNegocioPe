<?php

use App\Models\Store;
use App\Models\Product;

$store = Store::where('slug', 'josmia')->first();

if (!$store) {
    echo "Tienda 'josmia' no encontrada.\n";
    exit;
}

echo "Tienda: " . $store->name . "\n";

// 1. Subscription & Limits
$subscription = $store->subscription; // Should be latest
echo "Subscription ID: " . ($subscription ? $subscription->id : 'NULL') . "\n";

if ($subscription) {
    $snapshot = $subscription->getPlanSnapshot();
    echo "Plan Name: " . ($snapshot['name'] ?? 'N/A') . "\n";
    $limits = $snapshot['limits'] ?? [];
    echo "Max Products: " . ($limits['max_products'] ?? 'UNLIMITED') . "\n";
} else {
    echo "NO SUBSCRIPTION\n";
}

// 2. Product Count
$totalProducts = $store->products()->count();
$activeProducts = $store->products()->where('is_active', true)->count();
echo "Total Products: $totalProducts\n";
echo "Active Products: $activeProducts\n";

// 3. Can Create Logic
$maxProducts = $limits['max_products'] ?? 0;
$canCreate = false;
if ($subscription) {
    if ($maxProducts === null) {
        $canCreate = true;
    } else {
        $canCreate = $activeProducts < $maxProducts;
    }
}

echo "Can Create (Calculated): " . ($canCreate ? 'YES' : 'NO') . "\n";

// 4. Test Placeholder URL (View safety check)
try {
    $url = $store->getProductPlaceholderUrl();
    echo "Placeholder URL: $url\n";
} catch (\Exception $e) {
    echo "Error getting PlaceHolder: " . $e->getMessage() . "\n";
}
