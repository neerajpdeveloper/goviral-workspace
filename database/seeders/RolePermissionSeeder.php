<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin', 'description' => 'System Admin']);
        $managerRole = Role::create(['name' => 'Manager', 'slug' => 'manager', 'description' => 'Manager']);
        $employeeRole = Role::create(['name' => 'Employee', 'slug' => 'employee', 'description' => 'Employee']);

        $p1 = Permission::create(['name' => 'Manage Employees', 'slug' => 'manage-employees', 'module' => 'employees']);
        $p2 = Permission::create(['name' => 'Manage Tasks', 'slug' => 'manage-tasks', 'module' => 'tasks']);

        $adminRole->permissions()->attach([$p1->id, $p2->id]);
        $managerRole->permissions()->attach([$p2->id]);

        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@office.com',
            'password' => Hash::make('password123'),
        ]);
        $admin->roles()->attach($adminRole->id);
    }
}
