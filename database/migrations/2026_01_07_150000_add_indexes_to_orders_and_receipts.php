<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Asegurar columnas en ORDERS
        Schema::table('orders', function (Blueprint $table) {
            // Verificar si faltan columnas críticas (aunque deberían estar por el create base)
            // Aquí solo agregamos índices
            $table->index(['store_id', 'created_at'], 'idx_orders_store_created');
            $table->index(['store_id', 'payment_status'], 'idx_orders_store_payment');
            $table->index(['store_id', 'status'], 'idx_orders_store_status');
        });

        // 2. Asegurar columnas en ORDER_RECEIPTS
        Schema::table('order_receipts', function (Blueprint $table) {
            // Agregar columnas faltantes si no existen
            if (!Schema::hasColumn('order_receipts', 'sunat_status')) {
                $table->string('sunat_status')->nullable()->after('items_snapshot');
                $table->string('sunat_ticket')->nullable()->after('sunat_status');
                $table->json('sunat_response')->nullable()->after('sunat_ticket'); // JSON type for Postgres
                $table->string('sunat_xml_path')->nullable()->after('sunat_response');
                $table->string('sunat_cdr_path')->nullable()->after('sunat_xml_path');
                $table->text('sunat_error')->nullable()->after('sunat_cdr_path');
                $table->timestamp('sunat_accepted_at')->nullable()->after('sunat_error');
            }

            if (!Schema::hasColumn('order_receipts', 'delivery_metadata')) {
                $table->json('delivery_metadata')->nullable()->after('sunat_accepted_at');
            }

            // Agregar índices
            $table->index(['store_id', 'created_at'], 'idx_receipts_store_created');
            $table->index(['store_id', 'sunat_status'], 'idx_receipts_store_sunat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_store_created');
            $table->dropIndex('idx_orders_store_payment');
            $table->dropIndex('idx_orders_store_status');
        });

        Schema::table('order_receipts', function (Blueprint $table) {
            $table->dropIndex('idx_receipts_store_created');
            $table->dropIndex('idx_receipts_store_sunat');

            // Opcional: Eliminar columnas si quisieras revertir todo (pero peligroso en producción)
            // $table->dropColumn(['sunat_status', ...]);
        });
    }
};
