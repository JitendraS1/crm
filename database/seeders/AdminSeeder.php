<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = DB::table('roles')->where('name', 'Admin')->value('id');

        DB::table('users')->insert([
            'name' => 'System Admin',
            'email' => 'admin@landerp.local',
            'phone' => '9999999999',
            'password' => Hash::make('ChangeMe@123'),
            'role_id' => $adminRole,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
