<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('product_reservation_payments')) {

            $indexes = DB::select(
                'SHOW INDEX FROM product_reservation_payments'
            );

            $exists = collect($indexes)->contains(
                fn ($index) =>
                    $index->Key_name === 'prp_res_pay_type_idx'
            );

            if (!$exists) {
                Schema::table('product_reservation_payments', function (Blueprint $table) {
                    $table->index(
                        ['product_reservation_id', 'payment_type'],
                        'prp_res_pay_type_idx'
                    );
                });
            }

            return;
        }

        Schema::create('product_reservation_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_reservation_id')
                ->constrained('product_reservations')
                ->cascadeOnDelete();

            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('payment_type', 20);
            $table->decimal('amount', 14, 3);
            $table->string('payment_method', 50)->nullable();
            $table->string('reference', 120)->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(
                ['product_reservation_id', 'payment_type'],
                'prp_res_pay_type_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reservation_payments');
    }
};
