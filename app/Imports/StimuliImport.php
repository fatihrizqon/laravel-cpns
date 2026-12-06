<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;

class StimuliImport extends BaseImport
{
    protected string $currentTimestamp;

    public function __construct(?string $batchId = null)
    {
        parent::__construct('stimuli', $batchId);

        $this->currentTimestamp = now()->toDateTimeString();
    }

    /**
     * Map Excel row to database columns array
     */
    protected function mapRow(array $row): ?array
    {
        if (empty($row['s_key'])) {
            $this->logError($row, "The 's_key' column cannot be empty.");
            return null;
        }

        return [
            's_key'       => $row['s_key'],
            'title'       => $row['title'] ?? null,
            'body'        => $row['body'] ?? null,
            'body_format' => $row['body_format'] ?? 'text',
            'image'       => $row['image'] ?? null,
            'created_at'  => $this->currentTimestamp,
            'updated_at'  => $this->currentTimestamp,
        ];
    }

    /**
     * Eksekusi data dalam jumlah besar sekaligus
     */
    protected function processBatch(array $data): void
    {
        DB::table('stimuli')->insertOrIgnore($data);
    }
}
