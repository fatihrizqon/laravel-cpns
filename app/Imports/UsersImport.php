<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersImport extends BaseImport
{
    protected string $dummyPasswordHash;
    protected string $currentTimestamp;

    public function __construct(?string $batchId = null)
    {
        // Panggil konstruktor parent dengan nama modul 'users'
        parent::__construct('users', $batchId);

        // Generate password hash & timestamp sekali saja di awal object instantiation.
        // Ini menghindari hashing berulang per baris yang bisa bikin bottleneck.
        $this->dummyPasswordHash = Hash::make(Str::random(24));
        $this->currentTimestamp = now()->toDateTimeString();
    }

    /**
     * Map Excel row to database columns array
     */
    protected function mapRow(array $row): ?array
    {
        // Validation 1: Required
        if (empty($row['email'])) {
            $this->logError($row, "The 'email' column cannot be empty.");
            return null;
        }
        if (empty($row['username'])) {
            $this->logError($row, "The 'username' column cannot be empty.");
            return null;
        }

        // Validation 2: Email format
        if (!filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
            $this->logError($row, "Invalid email format: " . $row['email']);
            return null;
        }

        return [
            'username' => $row['username'],
            'name'     => $row['name'] ?? $row['username'],
            'email'    => $row['email'],
            // Sesuaikan status (misal: active = 1, inactive = 0)
            'status'   => (strtolower($row['status'] ?? '') === 'inactive') ? 0 : 1,
            'password' => $this->dummyPasswordHash,
            'created_at' => $this->currentTimestamp,
            'updated_at' => $this->currentTimestamp,
        ];
    }

    /**
     * Eksekusi data dalam jumlah besar sekaligus
     */
    protected function processBatch(array $data): void
    {
        // Menggunakan insertOrIgnore akan mengabaikan data jika 
        // terdapat duplikasi pada field unik (misal: email atau username).
        DB::table('users')->insertOrIgnore($data);
    }
}
