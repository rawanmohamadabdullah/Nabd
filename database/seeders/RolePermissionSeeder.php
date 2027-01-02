<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';


        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $rolesPermissions = [
            'admin' => [
                'manage.cities',
                'manage.blood-banks',
                'manage.staff',
                'view.all.requests',
                'view.global.statistics',
            ],
            'staff' => [
                'manage.bank.requests',
                'manage.bank.appointments',
                'record.appointment.result',
                'view.bank.statistics',
            ],
            'donor' => [
                'manage.own.profile',
                'view.matching.requests',
                'manage.own.appointments',
                'view.own.donations',
            ],
        ];


        $allPermissions = collect($rolesPermissions)->flatten()->unique();

        foreach ($allPermissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name'       => $permissionName,
                'guard_name' => $guard,
            ]);
        }


        app(PermissionRegistrar::class)->forgetCachedPermissions();


        foreach ($rolesPermissions as $roleName => $permissions) {
            $role = Role::query()->firstOrCreate([
                'name'       => $roleName,
                'guard_name' => $guard,
            ]);

            $permissionIds = Permission::query()
                ->where('guard_name', $guard)
                ->whereIn('name', $permissions)
                ->pluck('id');

            $role->permissions()->sync($permissionIds);
        }


        app(PermissionRegistrar::class)->forgetCachedPermissions();


        $users = [
            'admin' => ['name' => 'مدير المنصة', 'email' => 'admin@nabd.test', 'phone' => '0900000001'],
            'staff' => ['name' => 'رنا', 'email' => 'staff@nabd.test', 'phone' => '0900000002'],
            'donor' => ['name' => 'علي', 'email' => 'donor@nabd.test', 'phone' => '0900000003'],
        ];

        foreach ($users as $roleName => $data) {
            $user = User::query()->firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'phone'    => $data['phone'],
                    'password' => Hash::make('password'),
                ]
            );

            $user->syncRoles([$roleName]);
        }
    }
}
