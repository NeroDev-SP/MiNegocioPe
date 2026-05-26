<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * 
     * Agrega order_number para numeración visible por tienda.
     * 
     * ARQUITECTURA MULTI-TENANT:
     * - id: PK global, técnico, nadie lo ve
     * - order_number: Número visible, se reinicia por tienda (#1, #2, #3...)
     * - Índice único compuesto (store_id, order_number) previene duplicados
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Campo order_number: numeración visible por tienda
            $table->unsignedInteger('order_number')->after('store_id')->nullable();

            // Índice único compuesto: garantiza que no haya duplicados dentro de una tienda
            // Ejemplo: tienda_a puede tener order_number=1, tienda_b también puede tener order_number=1
            // Pero tienda_a NO puede tener dos pedidos con order_number=1
            $table->unique(['store_id', 'order_number'], 'orders_store_order_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Eliminar índice único primero
            $table->dropUnique('orders_store_order_unique');

            // Eliminar columna
            $table->dropColumn('order_number');
        });
    }
};
