<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Admin', 'Manager', 'TeleSales', 'Sales', 'HR', 'Accountant'];
        foreach ($roles as $role) {
            DB::table('roles')->insert(['name' => $role, 'created_at' => now(), 'updated_at' => now()]);
        }

        $permissions = [
            'dashboard.view',
            'leads.view', 'leads.create', 'leads.edit', 'leads.delete',
            'customers.view', 'customers.create', 'customers.edit', 'customers.delete',
            'plots.view', 'plots.create', 'plots.edit',
            'bookings.view', 'bookings.create',
            'reports.view', 'hr.view', 'finance.view'
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->insert(['name' => $permission, 'created_at' => now(), 'updated_at' => now()]);
        }

        $adminRole = DB::table('roles')->where('name', 'Admin')->value('id');
        $permissionIds = DB::table('permissions')->pluck('id');
        foreach ($permissionIds as $permissionId) {
            DB::table('role_permission')->insert(['role_id' => $adminRole, 'permission_id' => $permissionId]);
        }
    }
}
