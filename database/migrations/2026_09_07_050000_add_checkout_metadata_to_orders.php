<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('checkout_token', 64)
                ->nullable()
                ->unique()
                ->after('order_number');

            $table->foreignId('customer_address_id')
                ->nullable()
                ->after('user_id')
                ->constrained('customer_addresses')
                ->nullOnDelete();

            $table->foreignId('shipping_zone_id')
                ->nullable()
                ->after('delivery_method')
                ->constrained('shipping_zones')
                ->nullOnDelete();

            $table->foreignId('shipping_service_id')
                ->nullable()
                ->after('shipping_zone_id')
                ->constrained('shipping_services')
                ->nullOnDelete();

            $table->boolean('is_gift')
                ->default(false)
                ->after('notes');

            $table->text('gift_message')
                ->nullable()
                ->after('is_gift');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(
                ['customer_address_id']
            );
            $table->dropForeign(
                ['shipping_zone_id']
            );
            $table->dropForeign(
                ['shipping_service_id']
            );

            $table->dropUnique(
                ['checkout_token']
            );

            $table->dropColumn([
                'checkout_token',
                'customer_address_id',
                'shipping_zone_id',
                'shipping_service_id',
                'is_gift',
                'gift_message',
            ]);
        });
    }
};
