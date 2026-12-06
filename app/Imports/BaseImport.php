<?php

namespace App\Imports;

use App\Models\ImportBatch;
use App\Models\ImportError;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\BeforeImport;

use Maatwebsite\Excel\Concerns\RegistersEventListeners;

abstract class BaseImport implements ToArray, WithChunkReading, ShouldQueue, WithHeadingRow, WithEvents
{
    use RegistersEventListeners;

    public string $importBatchId;
    public string $moduleName;

    public function __construct(string $moduleName, ?string $importBatchId = null)
    {
        $this->moduleName    = $moduleName;
        $this->importBatchId = $importBatchId ?? (string) Str::uuid();
    }

    public static function beforeImport(BeforeImport $event)
    {
        $import = $event->getConcernable();
        ImportBatch::where('batch_id', $import->importBatchId)
            ->update(['status' => 'processing']);
    }

    public static function afterImport(AfterImport $event)
    {
        $import = $event->getConcernable();
        $batch = ImportBatch::where('batch_id', $import->importBatchId)->first();
        
        if ($batch) {
            // If already marked as failed by failure handler, do not overwrite
            if ($batch->status === 'failed') {
                return;
            }

            // Check if file had 0 rows
            if ($batch->total_rows === 0) {
                $status = 'failed';
                ImportError::create([
                    'import_batch_id' => $batch->batch_id,
                    'module_name'     => $batch->module_name,
                    'row_data'        => ['error' => 'Empty File'],
                    'error_message'   => 'The uploaded file does not contain any data rows.',
                ]);
                $batch->increment('error_rows', 1, ['total_rows' => 1]);
            } else {
                // If 0 succeeded and errors occurred, mark as failed
                $status = ($batch->success_rows === 0 && $batch->error_rows > 0) ? 'failed' : 'done';
            }

            $batch->update(['status' => $status]);
            $batch->refresh();
            
            $user = \App\Models\User::find($batch->user_id);
            if ($user) {
                $user->notify(new \App\Notifications\ImportCompletedNotification($batch));
            }
        }
    }

    /**
     * Handle ImportFailed event from Maatwebsite Excel.
     */
    public function importFailed(\Maatwebsite\Excel\Events\ImportFailed $event): void
    {
        $this->handleFailure($event->getException());
    }

    /**
     * Handle queue job failure called directly on the import instance by Laravel/Excel.
     */
    public function failed(\Throwable $e): void
    {
        $this->handleFailure($e);
    }

    /**
     * Centralized failure handler to mark batch as failed and notify user.
     */
    public function handleFailure(\Throwable|string $e): void
    {
        $batch = ImportBatch::where('batch_id', $this->importBatchId)->first();
        if (!$batch || $batch->status === 'failed') {
            return;
        }

        $errorMessage = $e instanceof \Throwable ? $e->getMessage() : (string) $e;
        \Log::error("Import batch {$this->importBatchId} failed: " . $errorMessage);

        $batch->update([
            'status' => 'failed',
        ]);

        ImportError::create([
            'import_batch_id' => $this->importBatchId,
            'module_name'     => $this->moduleName,
            'row_data'        => ['error' => 'System / Processing Exception'],
            'error_message'   => $errorMessage,
        ]);

        $batch->increment('error_rows', 1, [
            'total_rows' => DB::raw('total_rows + 1'),
        ]);

        $batch->refresh();

        $user = \App\Models\User::find($batch->user_id);
        if ($user) {
            $user->notify(new \App\Notifications\ImportCompletedNotification($batch));
        }
    }

    /**
     * Mencatat error dari validasi row ke tabel import_errors.
     */
    protected function logError(array $row, string $message): void
    {
        // Langsung update database agar tidak hilang state-nya saat jalan di Queue
        ImportBatch::where('batch_id', $this->importBatchId)->increment('error_rows', 1, ['total_rows' => DB::raw('total_rows + 1')]);

        ImportError::create([
            'import_batch_id' => $this->importBatchId,
            'module_name'     => $this->moduleName,
            'row_data'        => $row,
            'error_message'   => $message,
        ]);
    }

    /**
     * Tentukan ukuran chunk (jumlah baris yang diproses sekaligus).
     * Dapat di-override di child class jika perlu.
     */
    public function chunkSize(): int
    {
        return 5000;
    }

    /**
     * Memproses baris per chunk.
     */
    public function array(array $rows): void
    {
        $data = [];

        foreach ($rows as $row) {
            $mapped = $this->mapRow($row);

            if ($mapped) {
                $data[] = $mapped;
            }
        }

        if (!empty($data)) {
            try {
                $this->processBatch($data);
                
                $count = count($data);
                ImportBatch::where('batch_id', $this->importBatchId)
                    ->increment('success_rows', $count, ['total_rows' => DB::raw("total_rows + {$count}")]);
            } catch (\Throwable $e) {
                \Log::error('Batch import failed: ' . $e->getMessage());

                $count = count($data);
                ImportBatch::where('batch_id', $this->importBatchId)
                    ->increment('error_rows', $count, ['total_rows' => DB::raw("total_rows + {$count}")]);

                foreach ($data as $failedRow) {
                    ImportError::create([
                        'import_batch_id' => $this->importBatchId,
                        'module_name'     => $this->moduleName,
                        'row_data'        => $failedRow,
                        'error_message'   => 'Database error: ' . $e->getMessage(),
                    ]);
                }
            }
        }
    }

    /**
     * Petakan data array dari baris Excel menjadi array yang siap di-insert ke DB.
     * Return null jika baris ingin dilewati (skip).
     */
    abstract protected function mapRow(array $row): ?array;

    /**
     * Logika untuk memproses/mengeksekusi batch insert ke database.
     * Menggunakan query builder (DB::table) direkomendasikan untuk extreme performance.
     */
    abstract protected function processBatch(array $data): void;
}
