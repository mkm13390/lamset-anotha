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
        Schema::create('product_reservations', function (Blueprint $table) {
            $table->id();
            $table->string("reservation_number", 60)->unique();
            $table->foreignId("user_id")->nullable()->constrained("users")->nullOnDelete();
            $table->string("customer_name", 200);
            $table->string("customer_phone", 30);
            $table->string("customer_email")->nullable();
            $table->decimal("subtotal", 14, 3);
            $table->decimal("deposit_amount", 14, 3)->default(0);
            $table->decimal("deposit_paid", 14, 3)->default(0);
            $table->decimal("remaining_amount", 14, 3);
            $table->string("currency", 3)->default("OMR");
            $table->string("status", 40)->default("pending_approval");
            $table->string("payment_status", 40)->default("unpaid");
            $table->timestamp("confirmed_at")->nullable();
            $table->timestamp("expires_at")->nullable();
            $table->timestamp("cancelled_at")->nullable();
            $table->foreignId("approved_by")->nullable()->constrained("users")->nullOnDelete();
            $table->timestamp("approved_at")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_reservations');
    }
};
