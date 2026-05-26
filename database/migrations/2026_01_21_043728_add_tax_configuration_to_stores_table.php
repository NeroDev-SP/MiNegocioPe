<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('charges_tax')->default(true)->after('currency');
            $table->string('tax_region')->nullable()->after('charges_tax');
            $table->decimal('tax_rate', 5, 2)->default(18.00)->after('tax_region');
        });

        // Actualizar tiendas existentes con configuración por defecto
        DB::table('stores')->update([
            'charges_tax' => true,
            'tax_region' => 'costa',
            'tax_rate' => 18.00,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['charges_tax', 'tax_region', 'tax_rate']);
        });
    }
};
