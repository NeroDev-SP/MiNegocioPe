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
        Schema::create('store_onboarding_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('step'); // complete_store_data, create_first_product, create_first_order, approve_payment, issue_receipt, send_receipt
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Un paso por store (idempotencia)
            $table->unique(['store_id', 'step']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_onboarding_steps');
    }
};
