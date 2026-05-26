<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Nota: Esta migración solo aplica si la tabla plans ya existe con la estructura antigua.
     * Si se ejecuta desde cero, la migración create_plans_table ya incluye estos campos.
     */
    public function up(): void
    {
        // Solo aplicar si la tabla existe (para migraciones en sistemas existentes)
        if (Schema::hasTable('plans')) {
            Schema::table('plans', function (Blueprint $table) {
                // Agregar code después de id (solo si no existe)
                if (!Schema::hasColumn('plans', 'code')) {
                    $table->string('code')->unique()->after('id');
                }

                // Renombrar price a price_monthly (solo si existe price y no existe price_monthly)
                if (Schema::hasColumn('plans', 'price') && !Schema::hasColumn('plans', 'price_monthly')) {
                    $table->renameColumn('price', 'price_monthly');
                }

                // Agregar features (solo si no existe)
                if (!Schema::hasColumn('plans', 'features')) {
                    $table->jsonb('features')->nullable()->after('max_orders_per_month');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('plans')) {
            Schema::table('plans', function (Blueprint $table) {
                if (Schema::hasColumn('plans', 'code')) {
                    $table->dropColumn('code');
                }
                if (Schema::hasColumn('plans', 'price_monthly') && !Schema::hasColumn('plans', 'price')) {
                    $table->renameColumn('price_monthly', 'price');
                }
                if (Schema::hasColumn('plans', 'features')) {
                    $table->dropColumn('features');
                }
            });
        }
    }
};
