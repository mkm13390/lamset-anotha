<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coupons')) {
            Schema::table('coupons', function (Blueprint $table) {
                if (!Schema::hasColumn('coupons', 'max_discount_amount')) {
                    $table->decimal('max_discount_amount', 10, 3)->nullable();
                }
                if (!Schema::hasColumn('coupons', 'max_uses')) {
                    $table->unsignedInteger('max_uses')->nullable();
                }
                if (!Schema::hasColumn('coupons', 'max_uses_per_customer')) {
                    $table->unsignedInteger('max_uses_per_customer')->nullable();
                }
                if (!Schema::hasColumn('coupons', 'new_customers_only')) {
                    $table->boolean('new_customers_only')->default(false);
                }
            });
        }

        if (!Schema::hasTable('coupon_usages')) {
            Schema::create('coupon_usages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
                $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('customer_phone', 40)->nullable()->index();
                $table->string('customer_email', 190)->nullable()->index();
                $table->decimal('discount_amount', 12, 3)->default(0);
                $table->timestamp('used_at')->nullable()->index();
                $table->timestamps();
                $table->index(['coupon_id', 'user_id']);
                $table->index(['coupon_id', 'customer_phone'], 'coupon_usage_coupon_phone_idx');
                $table->index(['coupon_id', 'customer_email'], 'coupon_usage_coupon_email_idx');
            });
        }

        // Backfill previous coupon orders so historical redemptions count toward limits and reports.
        if (Schema::hasTable('orders') && Schema::hasTable('coupons')) {
            DB::table('orders')
                ->whereNotNull('coupon_code')
                ->where('coupon_code', '<>', '')
                ->orderBy('id')
                ->chunkById(500, function ($orders) {
                    foreach ($orders as $order) {
                        $couponId = DB::table('coupons')
                            ->whereRaw('UPPER(code) = ?', [strtoupper(trim((string) $order->coupon_code))])
                            ->value('id');

                        if (!$couponId) {
                            continue;
                        }

                        DB::table('coupon_usages')->updateOrInsert(
                            ['order_id' => $order->id],
                            [
                                'coupon_id' => $couponId,
                                'user_id' => $order->user_id,
                                'customer_phone' => preg_replace('/\D+/', '', (string) ($order->phone ?? '')) ?: null,
                                'customer_email' => strtolower(trim((string) ($order->email ?? ''))) ?: null,
                                'discount_amount' => $order->discount_amount ?? 0,
                                'used_at' => $order->created_at ?? now(),
                                'created_at' => $order->created_at ?? now(),
                                'updated_at' => $order->updated_at ?? now(),
                            ]
                        );
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');

        if (Schema::hasTable('coupons')) {
            Schema::table('coupons', function (Blueprint $table) {
                foreach (['max_discount_amount', 'max_uses', 'max_uses_per_customer', 'new_customers_only'] as $column) {
                    if (Schema::hasColumn('coupons', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
