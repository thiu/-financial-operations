<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;


class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // super admin
        Role::firstOrCreate(['name' => 'super-admin']);
        User::find(1)->assignRole('super-admin');


        // system access
        Permission::firstOrCreate(['name' => 'system access']);
        Role::firstOrCreate(['name' => 'system-access'])->givePermissionTo(['system access']);


        // users
        Permission::firstOrCreate(['name' => 'show user']);
        Permission::firstOrCreate(['name' => 'write user']);
        // manage users
        Role::firstOrCreate(['name' => 'manage-users'])->givePermissionTo(['show user', 'write user']);
        // show users
        Role::firstOrCreate(['name' => 'show-users'])->givePermissionTo(['show user']);


        // clients
        Permission::firstOrCreate(['name' => 'show client']);
        Permission::firstOrCreate(['name' => 'write client']);
        // manage clients
        Role::firstOrCreate(['name' => 'manage-clients'])->givePermissionTo(['show client', 'write client']);
        // show clients
        Role::firstOrCreate(['name' => 'show-clients'])->givePermissionTo(['show client']);
        
        
        // credit analysis
        Permission::firstOrCreate(['name' => 'show credit analysis']);
        Permission::firstOrCreate(['name' => 'write credit analysis']);
        Permission::firstOrCreate(['name' => 'upload credit analysis']);
        // manage credit analysis
        Role::firstOrCreate(['name' => 'manage-credit-analysis'])->givePermissionTo(['show credit analysis', 'write credit analysis', 'upload credit analysis']);
        // show credit analysis
        Role::firstOrCreate(['name' => 'show-credit-analysis'])->givePermissionTo(['show credit analysis', 'upload credit analysis']);


    }
}
