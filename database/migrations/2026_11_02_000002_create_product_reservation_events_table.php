<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_reservation_events')) {
            Schema::create('product_reservation_events', function (Blueprint $table) {
                $table->id();

                $table->foreignId('product_reservation_id')
                    ->constrained('product_reservations')
                    ->cascadeOnDelete();

                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->string('event_type', 60);
                $table->string('old_value', 120)->nullable();
                $table->string('new_value', 120)->nullable();
                $table->text('description')->nullable();

                $table->timestamps();

                $table->index(
                    ['product_reservation_id', 'created_at'],
                    'pre_events_res_created_idx'
                );
            });

            return;
        }

        $index = DB::select(
            "SHOW INDEX FROM `product_reservation_events`
             WHERE `Key_name` = ?",
            ['pre_events_res_created_idx']
        );

        if (empty($index)) {
            Schema::table('product_reservation_events', function (Blueprint $table) {
                $table->index(
                    ['product_reservation_id', 'created_at'],
                    'pre_events_res_created_idx'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reservation_events');
    }
};
