<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;

class QuestionsImport extends BaseImport
{
    protected string $currentTimestamp;

    public function __construct(?string $batchId = null)
    {
        parent::__construct('questions', $batchId);

        $this->currentTimestamp = now()->toDateTimeString();
    }

    /**
     * Map Excel row to database columns array
     */
    protected function mapRow(array $row): ?array
    {
        if (empty($row['q_key'])) {
            $this->logError($row, "The 'q_key' column cannot be empty.");
            return null;
        }
        if (empty($row['category_id'])) {
            $this->logError($row, "The 'category_id' column cannot be empty.");
            return null;
        }

        return [
            'q_key'          => $row['q_key'],
            'category_id'    => $row['category_id'],
            'scored_root_id' => $row['scored_root_id'] ?? null,
            'stimulus_id'    => $row['stimulus_id'] ?? null,
            'body'           => $row['body'] ?? null,
            'body_format'    => $row['body_format'] ?? 'text',
            'image'          => $row['image'] ?? null,
            'explanation'    => $row['explanation'] ?? null,
            'difficulty'     => $row['difficulty'] ?? null,
            'status'         => $row['status'] ?? 'published',
            'review_note'    => $row['review_note'] ?? null,
            'created_at'     => $this->currentTimestamp,
            'updated_at'     => $this->currentTimestamp,
        ];
    }

    /**
     * Eksekusi data dalam jumlah besar sekaligus
     */
    protected function processBatch(array $data): void
    {
        DB::table('questions')->insertOrIgnore($data);
    }
}
