<?php

namespace Database\Seeders;

use App\Enum\PermissionsEnum;
use App\Enum\RolesEnum;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // 1. Buat Permissions dasar (Basic)
        $basicPermissions = [
            PermissionsEnum::UsersRead->value,
            PermissionsEnum::UsersManage->value,
            PermissionsEnum::AuditRead->value,
        ];

        $allPermissions = [];
        foreach ($basicPermissions as $permName) {
            $allPermissions[$permName] = Permission::firstOrCreate(['name' => $permName]);
        }

        // 2. Buat User Superadmin (Platform level)
        $administrator = User::firstOrCreate(
            ['email' => 'administrator@example.com'],
            [
                'username' => 'administrator',
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => Carbon::now(),
                'status' => 1,
            ]
        );

        // 3. Buat User Owner Contoh
        $owner = User::firstOrCreate(
            ['email' => 'owner@example.com'],
            [
                'username' => 'owner',
                'name' => 'Perdana Owner',
                'password' => Hash::make('password'),
                'email_verified_at' => Carbon::now(),
                'status' => 1,
            ]
        );

        // 4. Buat Roles (Global)
        $ownerRole = Role::firstOrCreate(['name' => RolesEnum::Owner->value]);
        $adminRole = Role::firstOrCreate(['name' => RolesEnum::Admin->value]);
        $accountantRole = Role::firstOrCreate(['name' => RolesEnum::Accountant->value]);
        $staffRole = Role::firstOrCreate(['name' => RolesEnum::Staff->value]);

        // Owner mendapat seluruh basic permissions
        $ownerRole->syncPermissions(array_values($allPermissions));

        // Admin
        $adminRole->syncPermissions([
            $allPermissions[PermissionsEnum::UsersRead->value],
            $allPermissions[PermissionsEnum::UsersManage->value],
            $allPermissions[PermissionsEnum::AuditRead->value],
        ]);

        // Accountant
        $accountantRole->syncPermissions([
            $allPermissions[PermissionsEnum::AuditRead->value],
        ]);

        // Staff
        $staffRole->syncPermissions([]);

        // Assign role owner ke user owner
        $owner->assignRole($ownerRole);

        // Assign administrator role ke administrator user
        $administratorRole = Role::firstOrCreate(['name' => RolesEnum::Superadmin->value]);
        $administratorRole->syncPermissions(array_values($allPermissions));
        $administrator->assignRole($administratorRole);

        // Inject bank soal jika dump.sql tersedia
        // $dumpPath = database_path('snippets/dump.sql');
        // if (file_exists($dumpPath)) {
        //     $sql = preg_replace('/^\\\\(un)?restrict .*$/m', '', file_get_contents($dumpPath));
        //     \Illuminate\Support\Facades\DB::unprepared($sql);
        // }
    }
}
