<?php

namespace App\Enum;

enum RolesEnum: string
{
    case Superadmin = 'superadmin';
    case Owner = 'owner';
    case Admin = 'admin';
    case Accountant = 'accountant';
    case Staff = 'staff';

    public static function labels(): array
    {
        return [
            self::Superadmin->value => 'Superadmin (Platform)',
            self::Owner->value => 'Owner',
            self::Admin->value => 'Admin',
            self::Accountant->value => 'Accountant',
            self::Staff->value => 'Staff',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->value] ?? $this->value;
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Owner      => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
            self::Admin      => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
            self::Accountant => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
            self::Staff      => 'bg-gray-100 text-gray-800 dark:bg-neutral-800 dark:text-neutral-300',
            default          => 'bg-gray-100 text-gray-800 dark:bg-neutral-800 dark:text-neutral-300',
        };
    }

    /**
     * Role yang dapat dipilih/di-assign pada anggota perusahaan
     */
    public static function assignableRoles(): array
    {
        return [
            self::Admin->value      => self::Admin->label(),
            self::Accountant->value => self::Accountant->label(),
            self::Staff->value      => self::Staff->label(),
        ];
    }
}
