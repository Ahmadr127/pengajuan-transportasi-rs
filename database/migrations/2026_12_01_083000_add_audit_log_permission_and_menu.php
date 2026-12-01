<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('permissions')->updateOrInsert(
            ['name' => 'audit.view'],
            [
                'group' => 'Audit',
                'label' => 'Lihat audit log',
                'description' => 'Akses halaman audit log sistem.',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $permissionId = DB::table('permissions')->where('name', 'audit.view')->value('id');

        DB::table('menus')->updateOrInsert(
            ['key' => 'admin.audit-logs'],
            [
                'context' => 'admin',
                'section' => 'Pengaturan',
                'label' => 'Audit Log',
                'route_name' => 'admin.audit-logs.index',
                'url' => null,
                'icon' => 'history',
                'permission_name' => 'audit.view',
                'sort_order' => 95,
                'is_active' => true,
                'is_landing' => false,
                'show_sidebar' => true,
                'show_bottom_nav' => false,
                'active_pattern' => 'admin.audit-logs.*',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        if ($adminRoleId && $permissionId) {
            DB::table('permission_role')->updateOrInsert(
                ['role_id' => $adminRoleId, 'permission_id' => $permissionId],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }

        $superRoleId = DB::table('roles')->where('name', 'super-admin')->value('id');
        if ($superRoleId && $permissionId) {
            DB::table('permission_role')->updateOrInsert(
                ['role_id' => $superRoleId, 'permission_id' => $permissionId],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }

    public function down(): void
    {
        DB::table('menus')->where('key', 'admin.audit-logs')->delete();

        $permissionId = DB::table('permissions')->where('name', 'audit.view')->value('id');
        if ($permissionId) {
            DB::table('permission_role')->where('permission_id', $permissionId)->delete();
            DB::table('permissions')->where('id', $permissionId)->delete();
        }
    }
};
