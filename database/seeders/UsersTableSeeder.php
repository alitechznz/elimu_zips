<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Ensure role with correct guard_name exists
        $role = Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web']
        );
        // $role = Role::findByName('Super Admin');

        $admin = User::updateOrCreate(['id' => 1], [
            "name" => "admin",
            "email" => "admin.zips@admin.com",
            "password" => Hash::make("zips1234")
        ]);

        //$admin->syncRoles($role);
        $admin->assignRole($role);

        // Make sure all permissions use the same guard
        $permissions = Permission::all()->filter(function ($permission) {
            return $permission->guard_name === 'web';
        });

       // $role->givePermissionTo(Permission::all());

        // Give all 'web' guard permissions to the role
        $role->syncPermissions($permissions);
    }
}
