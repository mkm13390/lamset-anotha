<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE `product_badges`
            MODIFY `shape` ENUM(
                'pill',
                'rounded',
                'square',
                'corner',
                'ribbon',
                'slanted',
                'hexagon',
                'burst',
                'ticket',
                'outline'
            ) NOT NULL DEFAULT 'pill'
        ");
    }

    public function down(): void
    {
        DB::table('product_badges')
            ->whereIn('shape', [
                'ribbon',
                'slanted',
                'hexagon',
                'burst',
                'ticket',
                'outline',
            ])
            ->update(['shape' => 'rounded']);

        DB::statement("
            ALTER TABLE `product_badges`
            MODIFY `shape` ENUM(
                'pill',
                'rounded',
                'square',
                'corner'
            ) NOT NULL DEFAULT 'pill'
        ");
    }
};
