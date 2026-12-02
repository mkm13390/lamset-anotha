<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_bulk_presets')) {
            Schema::create('product_bulk_presets', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('action', 50);
                $table->decimal('default_value', 12, 3)->nullable();
                $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_bulk_runs')) {
            Schema::create('product_bulk_runs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->string('action', 50);
                $table->decimal('value', 12, 3)->nullable();
                $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
                $table->unsignedInteger('variant_count')->default(0);
                $table->string('reference', 80)->unique();
                $table->longText('snapshot_json');
                $table->timestamp('undone_at')->nullable();
                $table->timestamps();
            });
        }

        if (
            Schema::hasTable('product_bulk_presets')
            && DB::table('product_bulk_presets')->count() === 0
        ) {
            $now = now();

            DB::table('product_bulk_presets')->insert([
                ['name'=>'تعيين السعر','action'=>'price_set','default_value'=>null,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>10,'created_at'=>$now,'updated_at'=>$now],
                ['name'=>'خفض السعر %','action'=>'price_down_percent','default_value'=>10,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>20,'created_at'=>$now,'updated_at'=>$now],
                ['name'=>'سعر تخفيض مباشر','action'=>'sale_set','default_value'=>null,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>30,'created_at'=>$now,'updated_at'=>$now],
                ['name'=>'تعيين المخزون','action'=>'stock_set','default_value'=>null,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>40,'created_at'=>$now,'updated_at'=>$now],
                ['name'=>'إضافة مخزون','action'=>'stock_add','default_value'=>1,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>50,'created_at'=>$now,'updated_at'=>$now],
                ['name'=>'خصم مخزون','action'=>'stock_sub','default_value'=>1,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>60,'created_at'=>$now,'updated_at'=>$now],
                ['name'=>'تفعيل الخيارات','action'=>'status_on','default_value'=>null,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>70,'created_at'=>$now,'updated_at'=>$now],
                ['name'=>'إيقاف الخيارات','action'=>'status_off','default_value'=>null,'warehouse_id'=>null,'is_active'=>true,'sort_order'=>80,'created_at'=>$now,'updated_at'=>$now],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_bulk_runs');
        Schema::dropIfExists('product_bulk_presets');
    }
};
