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
        Schema::create('product_reservation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId("product_reservation_id")->constrained("product_reservations")->cascadeOnDelete();
            $table->foreignId("product_id")->constrained("products")->cascadeOnDelete();
            $table->foreignId("product_variant_id")->nullable()->constrained("product_variants")->nullOnDelete();
            $table->string("product_name_ar", 255);
            $table->string("product_name_en", 255)->nullable();
            $table->string("sku", 255)->nullable();
            $table->string("color_name_ar", 255)->nullable();
            $table->string("color_name_en", 255)->nullable();
            $table->string("size", 255)->nullable();
            $table->integer("quantity")->unsigned()->default(1);
            $table->decimal("unit_price", 14, 3);
            $table->decimal("line_total", 14, 3);
            $table->string("image", 255)->nullable();
    
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_reservation_items');
    }
};
