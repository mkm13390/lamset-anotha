<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('product_variants')) {
            $variantImageMissing = ! Schema::hasColumn('product_variants', 'image');
            $variantSortMissing = ! Schema::hasColumn('product_variants', 'sort_order');

            if ($variantImageMissing || $variantSortMissing) {
                Schema::table('product_variants', function (Blueprint $table) use (
                    $variantImageMissing,
                    $variantSortMissing
                ) {
                    if ($variantImageMissing) {
                        $table->string('image')->nullable();
                    }

                    if ($variantSortMissing) {
                        $table->unsignedInteger('sort_order')->default(0);
                    }
                });
            }
        }

        if (! Schema::hasTable('product_images')) {
            return;
        }

        $missing = [
            'product_id' => ! Schema::hasColumn('product_images', 'product_id'),
            'product_variant_id' => ! Schema::hasColumn('product_images', 'product_variant_id'),
            'image' => ! Schema::hasColumn('product_images', 'image'),
            'alt_text_ar' => ! Schema::hasColumn('product_images', 'alt_text_ar'),
            'alt_text_en' => ! Schema::hasColumn('product_images', 'alt_text_en'),
            'is_primary' => ! Schema::hasColumn('product_images', 'is_primary'),
            'sort_order' => ! Schema::hasColumn('product_images', 'sort_order'),
        ];

        if (! in_array(true, $missing, true)) {
            return;
        }

        Schema::table('product_images', function (Blueprint $table) use ($missing) {
            // Nullable foreign IDs keep legacy rows safe during an in-place upgrade.
            if ($missing['product_id']) {
                $table->unsignedBigInteger('product_id')->nullable()->index();
            }

            if ($missing['product_variant_id']) {
                $table->unsignedBigInteger('product_variant_id')->nullable()->index();
            }

            if ($missing['image']) {
                $table->string('image')->nullable();
            }

            if ($missing['alt_text_ar']) {
                $table->string('alt_text_ar')->nullable();
            }

            if ($missing['alt_text_en']) {
                $table->string('alt_text_en')->nullable();
            }

            if ($missing['is_primary']) {
                $table->boolean('is_primary')->default(false);
            }

            if ($missing['sort_order']) {
                $table->unsignedInteger('sort_order')->default(0);
            }
        });
    }

    public function down(): void
    {
        // Intentionally no-op. This is a compatibility repair for legacy databases,
        // and rollback must not remove columns that may contain production data.
    }
};
