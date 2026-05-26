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
        Schema::table("users", function (Blueprint $table) {
            // Add is_active column (default true)
            $table
                ->boolean("is_active")
                ->default(true)
                ->after("role");

            // Add index for performance
            $table->index("is_active");
        });

        // Update existing users to be active
        DB::table("users")->update(["is_active" => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("users", function (Blueprint $table) {
            $table->dropIndex(["is_active"]);
            $table->dropColumn("is_active");
        });
    }
};
