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
        Schema::create('notifications_sent', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('notification_type'); // plan_limit_warning, sunat_pending, invoice_due, subscription_past_due, critical_error
            $table->string('channel'); // email, whatsapp
            $table->json('metadata')->nullable(); // Datos adicionales (plan name, invoice_id, etc.)
            $table->timestamp('sent_at');
            $table->timestamps();

            // Índice para búsquedas rápidas por store y tipo
            $table->index(['store_id', 'notification_type']);
            
            // Nota: La idempotencia se maneja en el código verificando por fecha (wasSentToday)
            // No usamos unique constraint aquí porque permite múltiples notificaciones históricas
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications_sent');
    }
};
