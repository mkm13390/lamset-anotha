<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coupons')) {
            Schema::table('coupons', function (Blueprint $table) {
                if (!Schema::hasColumn('coupons', 'visibility')) {
                    $table->string('visibility', 20)->default('public')->after('is_active');
                }
                if (!Schema::hasColumn('coupons', 'assigned_user_id')) {
                    $table->foreignId('assigned_user_id')->nullable()->after('visibility')->constrained('users')->nullOnDelete();
                }
            });
        }

        if (!Schema::hasTable('coupon_excluded_products')) {
            Schema::create('coupon_excluded_products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['coupon_id', 'product_id']);
            });
        }

        if (!Schema::hasTable('coupon_excluded_variants')) {
            Schema::create('coupon_excluded_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
                $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['coupon_id', 'product_variant_id'], 'coupon_excluded_variants_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_excluded_variants');
        Schema::dropIfExists('coupon_excluded_products');
        if (Schema::hasColumn('coupons', 'assigned_user_id')) {
            Schema::table('coupons', function (Blueprint $table) {
                $table->dropConstrainedForeignId('assigned_user_id');
            });
        }
        if (Schema::hasColumn('coupons', 'visibility')) {
            Schema::table('coupons', fn (Blueprint $table) => $table->dropColumn('visibility'));
        }
    }
};
