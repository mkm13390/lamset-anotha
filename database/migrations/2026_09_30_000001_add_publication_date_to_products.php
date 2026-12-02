<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->timestamp('published_at')->nullable()->index();
        });
        // Existing products have no publication history. Preserve their age.
        DB::table('products')->where('is_active', true)->update(['published_at' => DB::raw('created_at')]);
    }
    public function down(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('published_at'));
    }
};
