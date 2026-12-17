<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $existing = DB::table('permissions')->where('code', 'sales.edit')->first();

        $id = $existing?->id ?? DB::table('permissions')->insertGetId([
            'name' => 'تعديل المبيعات',
            'code' => 'sales.edit',
            'group_name' => 'المبيعات',
            'description' => 'تعديل بيانات وتواريخ ومبالغ طلبات المتجر ومبيعات نقطة البيع.',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $has = DB::table('role_permissions')
            ->where('role', 'admin')
            ->where('permission_id', $id)
            ->exists();

        if (! $has) {
            DB::table('role_permissions')->insert([
                'role' => 'admin',
                'permission_id' => $id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        $id = DB::table('permissions')->where('code', 'sales.edit')->value('id');

        if ($id) {
            DB::table('role_permissions')->where('permission_id', $id)->delete();
            DB::table('user_permissions')->where('permission_id', $id)->delete();
            DB::table('permissions')->where('id', $id)->delete();
        }
    }
};
