<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;

class CategoriesImport extends BaseImport
{
    protected string $currentTimestamp;

    public function __construct(?string $batchId = null)
    {
        parent::__construct('categories', $batchId);

        $this->currentTimestamp = now()->toDateTimeString();
    }

    /**
     * Map Excel row to database columns array
     */
    protected function mapRow(array $row): ?array
    {
        if (empty($row['code'])) {
            $this->logError($row, "The 'code' column cannot be empty.");
            return null;
        }
        if (empty($row['name'])) {
            $this->logError($row, "The 'name' column cannot be empty.");
            return null;
        }

        return [
            'parent_id'          => $row['parent_id'] ?? null,
            'code'               => $row['code'],
            'number'             => $row['number'] ?? null,
            'name'               => $row['name'],
            'sort_order'         => $row['sort_order'] ?? 0,
            'depth'              => $row['depth'] ?? 0,
            'path'               => $row['path'] ?? null,
            'is_scored_root'     => filter_var($row['is_scored_root'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'passing_grade'      => $row['passing_grade'] ?? null,
            'points_per_correct' => $row['points_per_correct'] ?? null,
            'created_at'         => $this->currentTimestamp,
            'updated_at'         => $this->currentTimestamp,
        ];
    }

    /**
     * Eksekusi data dalam jumlah besar sekaligus
     */
    protected function processBatch(array $data): void
    {
        DB::table('categories')->insertOrIgnore($data);
    }
}
