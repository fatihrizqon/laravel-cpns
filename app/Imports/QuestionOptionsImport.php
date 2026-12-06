<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;

class QuestionOptionsImport extends BaseImport
{
    protected string $currentTimestamp;

    public function __construct(?string $batchId = null)
    {
        parent::__construct('question-options', $batchId);

        $this->currentTimestamp = now()->toDateTimeString();
    }

    /**
     * Map Excel row to database columns array
     */
    protected function mapRow(array $row): ?array
    {
        if (empty($row['question_id'])) {
            $this->logError($row, "The 'question_id' column cannot be empty.");
            return null;
        }
        if (empty($row['label'])) {
            $this->logError($row, "The 'label' column cannot be empty.");
            return null;
        }

        return [
            'question_id' => $row['question_id'],
            'label'       => $row['label'],
            'body'        => $row['body'] ?? null,
            'image'       => $row['image'] ?? null,
            'score'       => $row['score'] ?? 0,
            'explanation' => $row['explanation'] ?? null,
            'sort_order'  => $row['sort_order'] ?? 0,
            'created_at'  => $this->currentTimestamp,
            'updated_at'  => $this->currentTimestamp,
        ];
    }

    /**
     * Eksekusi data dalam jumlah besar sekaligus
     */
    protected function processBatch(array $data): void
    {
        DB::table('question_options')->insertOrIgnore($data);
    }
}
