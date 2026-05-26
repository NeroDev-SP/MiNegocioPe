<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            $table->integer('number'); // número de boleta por tienda
            $table->string('type'); // boleta

            $table->json('customer_snapshot')->nullable();
            $table->json('items_snapshot');

            $table->timestamps();

            // Unicidad por tienda
            $table->unique(['store_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_receipts');
    }
};
