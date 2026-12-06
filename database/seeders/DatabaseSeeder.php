<?php

namespace Database\Seeders;

use App\Enum\PermissionsEnum;
use App\Enum\RolesEnum;
use App\Models\Company;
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

        // 1. Buat semua Permissions (Global)
        $allPermissions = [];
        foreach (PermissionsEnum::cases() as $permCase) {
            $allPermissions[$permCase->value] = Permission::firstOrCreate(['name' => $permCase->value]);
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

        // 4. Buat Perusahaan Contoh (PT Contoh Akuntansi)
        $company = Company::firstOrCreate(
            ['name' => 'PT Contoh Akuntansi'],
            [
                'legal_name' => 'PT Contoh Akuntansi Indonesia',
                'tax_id' => '01.234.567.8-901.000',
                'currency' => 'IDR',
                'owner_id' => $owner->id,
                'status' => 1,
            ]
        );

        // Tambah owner ke anggota company
        $company->members()->syncWithoutDetaching([
            $owner->id => ['joined_at' => Carbon::now()],
        ]);
        $owner->update(['last_company_id' => $company->id]);

        // Atur Spatie team context ke company ini
        setPermissionsTeamId($company->id);

        // 5. Buat Roles untuk Company ini
        $ownerRole = Role::firstOrCreate(['name' => RolesEnum::Owner->value, 'company_id' => $company->id]);
        $adminRole = Role::firstOrCreate(['name' => RolesEnum::Admin->value, 'company_id' => $company->id]);
        $accountantRole = Role::firstOrCreate(['name' => RolesEnum::Accountant->value, 'company_id' => $company->id]);
        $staffRole = Role::firstOrCreate(['name' => RolesEnum::Staff->value, 'company_id' => $company->id]);

        // Matriks Permission sesuai PRD Bagian I §11
        // Owner mendapat seluruh permissions
        $ownerRole->syncPermissions(array_values($allPermissions));

        // Admin
        $adminRole->syncPermissions([
            $allPermissions[PermissionsEnum::CompanyRead->value],
            $allPermissions[PermissionsEnum::CompanyUpdate->value],
            $allPermissions[PermissionsEnum::UsersRead->value],
            $allPermissions[PermissionsEnum::UsersManage->value],
            $allPermissions[PermissionsEnum::CoaRead->value],
            $allPermissions[PermissionsEnum::CoaManage->value],
            $allPermissions[PermissionsEnum::TransactionsRead->value],
            $allPermissions[PermissionsEnum::TransactionsWrite->value],
            $allPermissions[PermissionsEnum::TransactionsPost->value],
            $allPermissions[PermissionsEnum::ReportsRead->value],
            $allPermissions[PermissionsEnum::ReportExport->value],
            $allPermissions[PermissionsEnum::FiscalRead->value],
            $allPermissions[PermissionsEnum::FiscalManage->value],
            $allPermissions[PermissionsEnum::BankManage->value],
            $allPermissions[PermissionsEnum::AuditRead->value],
        ]);

        // Accountant
        $accountantRole->syncPermissions([
            $allPermissions[PermissionsEnum::CompanyRead->value],
            $allPermissions[PermissionsEnum::CoaRead->value],
            $allPermissions[PermissionsEnum::CoaManage->value],
            $allPermissions[PermissionsEnum::TransactionsRead->value],
            $allPermissions[PermissionsEnum::TransactionsWrite->value],
            $allPermissions[PermissionsEnum::TransactionsPost->value],
            $allPermissions[PermissionsEnum::ReportsRead->value],
            $allPermissions[PermissionsEnum::ReportExport->value],
            $allPermissions[PermissionsEnum::FiscalRead->value],
            $allPermissions[PermissionsEnum::BankManage->value],
            $allPermissions[PermissionsEnum::AuditRead->value],
        ]);

        // Staff
        $staffRole->syncPermissions([
            $allPermissions[PermissionsEnum::CompanyRead->value],
            $allPermissions[PermissionsEnum::CoaRead->value],
            $allPermissions[PermissionsEnum::TransactionsRead->value],
            $allPermissions[PermissionsEnum::TransactionsWrite->value],
        ]);

        // Assign role owner ke user owner pada company ini
        $owner->assignRole($ownerRole);

        // Assign administrator role ke administrator user di scope company ini juga
        $administratorRole = Role::firstOrCreate(['name' => RolesEnum::Superadmin->value, 'company_id' => $company->id]);
        $administratorRole->syncPermissions(array_values($allPermissions));
        $administrator->assignRole($administratorRole);
    }
}
