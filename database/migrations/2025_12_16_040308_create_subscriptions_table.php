<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained();
            $table->string('status')->default('active'); // active, trial, past_due, suspended, cancelled, expired
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('renews_at')->nullable();
            $table->decimal('price_snapshot', 8, 2)->nullable(); // Precio congelado al momento de contratar
            $table->string('currency', 3)->default('PEN');
            $table->boolean('is_active')->default(true); // Para compatibilidad legacy
            $table->jsonb('limits_snapshot')->nullable(); // Límites congelados del plan
            $table->timestamps();

            // Índices para consultas comunes
            $table->index(['store_id', 'status']);
            $table->index(['status', 'ends_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
