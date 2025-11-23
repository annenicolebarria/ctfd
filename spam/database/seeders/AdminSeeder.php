<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions if they don't exist
        $editPermission = Permission::firstOrCreate(['name' => 'edit articles']);
        $deletePermission = Permission::firstOrCreate(['name' => 'delete articles']);
        $publishPermission = Permission::firstOrCreate(['name' => 'publish articles']);
        $unpublishPermission = Permission::firstOrCreate(['name' => 'unpublish articles']);

        // Create roles if they don't exist and assign permissions
        $role1 = Role::firstOrCreate(['name' => 'user']);
        if (!$role1->hasPermissionTo('edit articles')) {
            $role1->givePermissionTo('edit articles');
        }
        if (!$role1->hasPermissionTo('delete articles')) {
            $role1->givePermissionTo('delete articles');
        }

        $role2 = Role::firstOrCreate(['name' => 'staff']);
        $staffPermissions = ['edit articles', 'delete articles'];
        foreach ($staffPermissions as $permission) {
            if (!$role2->hasPermissionTo($permission)) {
                $role2->givePermissionTo($permission);
            }
        }

        $role3 = Role::firstOrCreate(['name' => 'admin']);
        $adminPermissions = ['publish articles', 'unpublish articles', 'edit articles', 'delete articles'];
        foreach ($adminPermissions as $permission) {
            if (!$role3->hasPermissionTo($permission)) {
                $role3->givePermissionTo($permission);
            }
        }

        // gets all permissions via Gate::before rule; see AuthServiceProvider

        // Create or update admin user
        $admin = User::firstOrNew(['email' => 'admin@gmail.com']);
        if (!$admin->exists) {
            $admin->fill([
                'profile_image' => null,
                'name' => 'Administrator',
                'address' => 'Bohol',
                'gender' => 'Female',
                'username' => 'admin',
                'phone_number' => '09512072888',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'remember_token' => Str::random(10),
            ])->save();
        }
        $admin->syncRoles([$role3->name]);

        // Create or update regular user
        $user = User::firstOrNew(['email' => 'user@gmail.com']);
        if (!$user->exists) {
            $user->fill([
                'profile_image' => null,
                'name' => 'Juan Dela Cruz',
                'address' => 'Cebu City',
                'gender' => 'Male',
                'username' => 'juan',
                'phone_number' => '09092002123',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'remember_token' => Str::random(10),
            ])->save();
        }
        $user->syncRoles([$role1->name]);
    }
}
