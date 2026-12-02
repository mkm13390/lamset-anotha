<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('product_variants', 'sale_price')) {
            Schema::table('product_variants', function (Blueprint $table) {
                $table->decimal('sale_price', 12, 3)
                    ->nullable()
                    ->after('price');
            });
        }

        if (! Schema::hasColumn('product_variants', 'sale_starts_at')) {
            Schema::table('product_variants', function (Blueprint $table) {
                $table->dateTime('sale_starts_at')
                    ->nullable()
                    ->after('sale_price');
            });
        }

        if (! Schema::hasColumn('product_variants', 'sale_ends_at')) {
            Schema::table('product_variants', function (Blueprint $table) {
                $table->dateTime('sale_ends_at')
                    ->nullable()
                    ->after('sale_starts_at');
            });
        }
    }

    public function down(): void
    {
        $columns = [];

        foreach ([
            'sale_price',
            'sale_starts_at',
            'sale_ends_at',
        ] as $column) {
            if (Schema::hasColumn('product_variants', $column)) {
                $columns[] = $column;
            }
        }

        if ($columns) {
            Schema::table(
                'product_variants',
                fn (Blueprint $table) =>
                    $table->dropColumn($columns)
            );
        }
    }
};
