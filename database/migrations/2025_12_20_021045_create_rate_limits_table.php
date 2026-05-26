<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Tabla de fallback para rate limiting si no hay Redis.
     * Normalmente se usa Cache (Redis/DB), pero esta tabla permite
     * queries directos si es necesario.
     */
    public function up(): void
    {
        Schema::create('rate_limits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('key'); // Ej: 'receipt.whatsapp', 'sunat.send'
            $table->integer('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamps();

            // Índice compuesto para búsquedas eficientes
            $table->unique(['store_id', 'key']);
            $table->index('expires_at'); // Para limpiar expirados
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rate_limits');
    }
};
