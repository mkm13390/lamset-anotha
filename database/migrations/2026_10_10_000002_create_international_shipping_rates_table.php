<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('international_shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('label')->nullable(); // e.g. "أقل من 1 كجم"
            $table->decimal('weight_from', 8, 3); // inclusive, kg
            $table->decimal('weight_to', 8, 3);   // inclusive, kg
            $table->decimal('price', 10, 3);      // OMR
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('international_shipping_rates');
    }
};
