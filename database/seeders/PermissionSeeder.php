<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // permissions
        $manageExams = Permission::firstOrCreate(['name' => 'manage exams', 'guard_name' => 'web']);
        $enterResults = Permission::firstOrCreate(['name' => 'enter results', 'guard_name' => 'web']);

        // role
        $role = Role::firstOrCreate(['name' => 'exams_manager', 'guard_name' => 'web']);
        $role->givePermissionTo([$manageExams, $enterResults]);

        // ensure there is at least one admin user for testing
        $user = User::first();
        if (! $user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        $user->assignRole($role->name);
    }
}
