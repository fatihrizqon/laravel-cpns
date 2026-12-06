<?php

namespace App\Enum;

enum PermissionsEnum: string
{
    // Company
    case CompanyRead = 'company:read';
    case CompanyUpdate = 'company:update';
    case CompanyDelete = 'company:delete';

    // Users
    case UsersRead = 'users:read';
    case UsersManage = 'users:manage';

    // Chart of Accounts
    case CoaRead = 'coa:read';
    case CoaManage = 'coa:manage';

    // Transactions
    case TransactionsRead = 'transactions:read';
    case TransactionsWrite = 'transactions:write';
    case TransactionsPost = 'transactions:post';

    // Reports
    case ReportsRead = 'reports:read';
    case ReportExport = 'report:export';

    // Fiscal
    case FiscalRead = 'fiscal:read';
    case FiscalManage = 'fiscal:manage';
    case FiscalUnlock = 'fiscal:unlock';

    // Approvals
    case ApprovalManage = 'approval:manage';
    case ApprovalDecide = 'approval:decide';

    // Bank
    case BankManage = 'bank:manage';
    case BankReconciliationComplete = 'bank-reconciliation:complete';

    // Audit & Ownership
    case AuditRead = 'audit:read';
    case OwnershipTransfer = 'ownership:transfer';

    public static function labels(): array
    {
        return [
            self::CompanyRead->value => 'Lihat Data Company',
            self::CompanyUpdate->value => 'Perbarui Data Company',
            self::CompanyDelete->value => 'Hapus Company',
            self::UsersRead->value => 'Lihat Pengguna',
            self::UsersManage->value => 'Kelola Pengguna & Hak Akses',
            self::CoaRead->value => 'Lihat Chart of Accounts',
            self::CoaManage->value => 'Kelola Chart of Accounts',
            self::TransactionsRead->value => 'Lihat Dokumen & Transaksi',
            self::TransactionsWrite->value => 'Buat & Edit Draft Transaksi',
            self::TransactionsPost->value => 'Posting, Konfirmasi & Reverse Transaksi',
            self::ReportsRead->value => 'Lihat Laporan Keuangan',
            self::ReportExport->value => 'Export Laporan Keuangan',
            self::FiscalRead->value => 'Lihat Tahun & Periode Fiskal',
            self::FiscalManage->value => 'Kelola & Tutup Periode/Tahun Fiskal',
            self::FiscalUnlock->value => 'Buka Kunci Periode Fiskal Terkunci',
            self::ApprovalManage->value => 'Kelola Workflow Persetujuan',
            self::ApprovalDecide->value => 'Setujui / Tolak Dokumen',
            self::BankManage->value => 'Kelola Rekening & Mutasi Bank',
            self::BankReconciliationComplete->value => 'Selesaikan Rekonsiliasi Bank',
            self::AuditRead->value => 'Lihat Jejak Audit Finansial',
            self::OwnershipTransfer->value => 'Transfer Kepemilikan Company',
        ];
    }

    public function label(): string
    {
        return self::labels()[$this->value] ?? $this->value;
    }
}
