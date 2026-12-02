<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_badges', function (Blueprint $table) {
            $table->id();

            $table->string('name_ar', 120);
            $table->string('name_en', 120)->nullable();

            $table->string('icon', 30)->nullable();

            $table->string('background_color', 20)
                ->default('#e21b23');

            $table->string('text_color', 20)
                ->default('#ffffff');

            $table->enum('shape', [
                'pill',
                'rounded',
                'square',
                'corner',
            ])->default('pill');

            $table->enum('position', [
                'top_right',
                'top_left',
                'bottom_right',
                'bottom_left',
            ])->default('top_right');

            $table->enum('type', [
                'manual',
                'new',
                'sold_out',
                'low_stock',
                'sale',
                'featured',
            ])->default('manual');

            $table->unsignedInteger('threshold')
                ->nullable();

            $table->unsignedInteger('priority')
                ->default(0);

            $table->boolean('show_on_card')
                ->default(true);

            $table->boolean('show_on_product')
                ->default(true);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });

        Schema::create('product_badge_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_badge_id')
                ->constrained('product_badges')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->cascadeOnDelete();

            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();

            $table->index([
                'product_id',
                'product_variant_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_badge_assignments');
        Schema::dropIfExists('product_badges');
    }
};
