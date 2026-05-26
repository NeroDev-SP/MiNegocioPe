<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderReceipt;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiTenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1 — Listado: Store A no ve data de Store B.
     * 
     * Escenario:
     * - Crear Store A y Store B
     * - Crear órdenes en ambas
     * - Login como owner de Store A
     * - GET /panel/orders
     * 
     * Assert: No se ve ninguna orden de Store B
     */
    public function test_store_a_cannot_see_store_b_orders_in_listing(): void
    {
        // Crear Store A y Store B
        $storeA = Store::create([
            'name' => 'Store A',
            'slug' => 'store-a',
            'ruc' => '12345678901',
            'business_name' => 'Store A Business',
            'plan' => 'basic',
            'is_active' => true,
        ]);
        $storeB = Store::create([
            'name' => 'Store B',
            'slug' => 'store-b',
            'ruc' => '12345678902',
            'business_name' => 'Store B Business',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        // Crear usuarios owners
        $userA = User::create([
            'store_id' => $storeA->id,
            'name' => 'Owner A',
            'email' => 'owner-a@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Crear órdenes en Store A
        $orderA1 = Order::create([
            'store_id' => $storeA->id,
            'customer_name' => 'Cliente A1',
            'customer_phone' => '999999999',
            'status' => 'paid',
            'payment_status' => 'paid',
            'currency' => 'PEN',
            'subtotal' => 100,
            'tax' => 18,
            'tax_rate' => 18.00,
            'total' => 118,
            'document_type' => 'dni',
        ]);
        $orderA2 = Order::create([
            'store_id' => $storeA->id,
            'customer_name' => 'Cliente A2',
            'customer_phone' => '999999998',
            'status' => 'paid',
            'payment_status' => 'paid',
            'currency' => 'PEN',
            'subtotal' => 100,
            'tax' => 18,
            'tax_rate' => 18.00,
            'total' => 118,
            'document_type' => 'dni',
        ]);

        // Crear órdenes en Store B
        $orderB1 = Order::create([
            'store_id' => $storeB->id,
            'customer_name' => 'Cliente B1',
            'customer_phone' => '999999997',
            'status' => 'paid',
            'payment_status' => 'paid',
            'currency' => 'PEN',
            'subtotal' => 100,
            'tax' => 18,
            'tax_rate' => 18.00,
            'total' => 118,
            'document_type' => 'dni',
        ]);
        $orderB2 = Order::create([
            'store_id' => $storeB->id,
            'customer_name' => 'Cliente B2',
            'customer_phone' => '999999996',
            'status' => 'paid',
            'payment_status' => 'paid',
            'currency' => 'PEN',
            'subtotal' => 100,
            'tax' => 18,
            'tax_rate' => 18.00,
            'total' => 118,
            'document_type' => 'dni',
        ]);

        // Login como owner de Store A
        $response = $this->actingAs($userA)->get('/panel/orders');

        // Assert: Solo ve órdenes de Store A
        $response->assertStatus(200);
        $response->assertSee('Cliente A1');
        $response->assertSee('Cliente A2');
        $response->assertDontSee('Cliente B1');
        $response->assertDontSee('Cliente B2');
    }

    /**
     * Test 2 — Acceso directo por ID: ID adivinado no funciona.
     * 
     * Escenario:
     * - Usuario A intenta acceder a orden de Store B usando ID
     * - GET /panel/orders/{order_de_store_B}
     * 
     * Assert: 404 (o 403, ambos válidos)
     */
    public function test_store_a_cannot_access_store_b_order_by_id(): void
    {
        // Crear Store A y Store B
        $storeA = Store::create([
            'name' => 'Store A',
            'slug' => 'store-a',
            'ruc' => '12345678901',
            'business_name' => 'Store A Business',
            'plan' => 'basic',
            'is_active' => true,
        ]);
        $storeB = Store::create([
            'name' => 'Store B',
            'slug' => 'store-b',
            'ruc' => '12345678902',
            'business_name' => 'Store B Business',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        // Crear usuarios owners
        $userA = User::create([
            'store_id' => $storeA->id,
            'name' => 'Owner A',
            'email' => 'owner-a@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Crear orden en Store B
        $orderB = Order::create([
            'store_id' => $storeB->id,
            'customer_name' => 'Cliente B',
            'customer_phone' => '999999999',
            'status' => 'paid',
            'payment_status' => 'paid',
            'currency' => 'PEN',
            'subtotal' => 100,
            'tax' => 18,
            'tax_rate' => 18.00,
            'total' => 118,
            'document_type' => 'dni',
        ]);

        // Usuario A intenta acceder a orden de Store B
        $response = $this->actingAs($userA)->get("/panel/orders/{$orderB->id}");

        // Assert: 404 (porque el scope no encuentra el registro)
        // O 403 si pasa el scope pero falla la policy (ambos válidos)
        $this->assertTrue(
            $response->isNotFound() || $response->isForbidden(),
            'Debe retornar 404 o 403 cuando Store A intenta acceder a orden de Store B'
        );
    }

    /**
     * Test adicional — Receipts también están aislados.
     */
    public function test_store_a_cannot_access_store_b_receipt_by_id(): void
    {
        // Crear Store A y Store B
        $storeA = Store::create([
            'name' => 'Store A',
            'slug' => 'store-a',
            'ruc' => '12345678901',
            'business_name' => 'Store A Business',
            'plan' => 'basic',
            'is_active' => true,
        ]);
        $storeB = Store::create([
            'name' => 'Store B',
            'slug' => 'store-b',
            'ruc' => '12345678902',
            'business_name' => 'Store B Business',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        // Crear usuarios owners
        $userA = User::create([
            'store_id' => $storeA->id,
            'name' => 'Owner A',
            'email' => 'owner-a@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Crear orden y receipt en Store B
        $orderB = Order::create([
            'store_id' => $storeB->id,
            'customer_name' => 'Cliente B',
            'customer_phone' => '999999999',
            'status' => 'paid',
            'payment_status' => 'paid',
            'currency' => 'PEN',
            'subtotal' => 100,
            'tax' => 18,
            'tax_rate' => 18.00,
            'total' => 118,
            'document_type' => 'dni',
        ]);

        $receiptB = OrderReceipt::create([
            'store_id' => $storeB->id,
            'order_id' => $orderB->id,
            'number' => 1,
            'type' => 'boleta',
            'currency' => 'PEN',
            'subtotal' => 100,
            'tax' => 18,
            'total' => 118,
            'issued_at' => now(),
        ]);

        // Usuario A intenta acceder a receipt de Store B
        $response = $this->actingAs($userA)->get("/panel/receipts/{$receiptB->id}/download");

        // Assert: 404 o 403
        $this->assertTrue(
            $response->isNotFound() || $response->isForbidden(),
            'Debe retornar 404 o 403 cuando Store A intenta acceder a receipt de Store B'
        );
    }
}

