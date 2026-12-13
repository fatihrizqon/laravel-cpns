<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class QuestionImportService
{
    public const ALLOWED_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    public const MAX_IMAGE_SIZE_BYTES = 2097152; // 2MB

    /**
     * Parse uploaded .xlsx or .zip file, validate rows, and return preview payload.
     */
    public function preparePreview(UploadedFile $file): array
    {
        $token = (string) Str::uuid();
        $extractDir = storage_path("app/private/import_tmp/{$token}");
        if (!is_dir($extractDir)) {
            mkdir($extractDir, 0755, true);
        }

        $xlsxPath = $extractDir . '/import.xlsx';
        copy($file->getRealPath(), $xlsxPath);

        $drawingsByCell = $this->extractDrawings($xlsxPath, $extractDir);
        $sheets = Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray {
            public function array(array $array): void {}
        }, $xlsxPath);
        $rawRows = $sheets[0] ?? [];

        if (count($rawRows) < 2) {
            return [
                'token' => $token,
                'images_dir' => $extractDir,
                'valid' => [],
                'skipped' => [],
                'errors' => [['row' => 1, 'column' => 'file', 'message' => 'File tidak memiliki baris data.']],
            ];
        }

        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawRows[0]);
        $headerIndexes = array_flip(array_filter($headers, fn ($h) => $h !== ''));
        $optionColumns = $this->parseOptionHeaders($headers);

        $existingCodes = Question::pluck('q_key')->map(fn ($k) => (string) $k)->flip()->all();
        $categoriesByCode = Category::pluck('id', 'code')->all();

        $seenInFile = [];
        $valid = [];
        $skipped = [];
        $errors = [];

        foreach (array_slice($rawRows, 1) as $idx => $rawRow) {
            $rowNumber = $idx + 2; // 1-based + header
            $assoc = [];
            foreach ($headers as $colIdx => $colName) {
                if ($colName !== '') {
                    $assoc[$colName] = isset($rawRow[$colIdx]) ? trim((string) $rawRow[$colIdx]) : '';
                }
            }

            // Lewati baris kosong sepenuhnya
            if (collect($assoc)->every(fn ($v) => $v === '')) {
                continue;
            }

            $qCode = $assoc['question_code'] ?? '';
            $categoryCode = $assoc['category'] ?? '';
            $body = $assoc['body'] ?? '';
            $status = in_array($assoc['status'] ?? '', ['draft', 'needs_review', 'published'], true) ? $assoc['status'] : 'draft';
            $imageColIdx = $headerIndexes['image'] ?? null;
            $imageDrawing = $this->findDrawing($drawingsByCell, $rowNumber, $imageColIdx, $assoc['image'] ?? '');
            $image = $imageDrawing ? $imageDrawing['filename'] : ($assoc['image'] ?? '');
            $explanation = $assoc['explanation'] ?? '';

            // Cek duplikat di DB
            if ($qCode !== '' && isset($existingCodes[$qCode])) {
                $skipped[] = [
                    'row' => $rowNumber,
                    'question_code' => $qCode,
                    'reason' => 'question_code sudah ada di database.',
                ];
                continue;
            }

            // Cek duplikat di dalam file
            if ($qCode !== '' && isset($seenInFile[$qCode])) {
                $skipped[] = [
                    'row' => $rowNumber,
                    'question_code' => $qCode,
                    'reason' => 'question_code duplikat di dalam file.',
                ];
                continue;
            }

            $rowErrors = [];
            if ($qCode === '') {
                $rowErrors[] = ['row' => $rowNumber, 'column' => 'question_code', 'message' => 'question_code wajib diisi.'];
            }
            if ($body === '') {
                $rowErrors[] = ['row' => $rowNumber, 'column' => 'body', 'message' => 'body soal wajib diisi.'];
            }
            if ($categoryCode === '' || !isset($categoriesByCode[$categoryCode])) {
                $rowErrors[] = ['row' => $rowNumber, 'column' => 'category', 'message' => "Kategori '{$categoryCode}' tidak ditemukan."];
            }

            if ($imageDrawing && $imageDrawing['error']) {
                $rowErrors[] = ['row' => $rowNumber, 'column' => 'image', 'message' => $imageDrawing['error']];
            }

            // Parse opsi dinamis
            $options = [];
            $sortOrder = 1;
            foreach ($optionColumns as $label => $cols) {
                $optBody = isset($cols['body']) ? ($assoc[$cols['body']] ?? '') : '';
                $optImgColName = $cols['image'] ?? null;
                $optImgColIdx = $optImgColName !== null ? ($headerIndexes[$optImgColName] ?? null) : null;
                $optImgCellVal = $optImgColName ? ($assoc[$optImgColName] ?? '') : '';
                $optDrawing = $this->findDrawing($drawingsByCell, $rowNumber, $optImgColIdx, $optImgCellVal);
                $optImage = $optDrawing ? $optDrawing['filename'] : $optImgCellVal;
                $optScoreRaw = isset($cols['score']) ? ($assoc[$cols['score']] ?? '') : '';
                $optExplanation = isset($cols['explanation']) ? ($assoc[$cols['explanation']] ?? '') : '';

                // Opsi yang body dan image-nya kosong dilewati
                if ($optBody === '' && $optImage === '') {
                    continue;
                }

                if ($optScoreRaw === '' || !is_numeric($optScoreRaw)) {
                    $rowErrors[] = [
                        'row' => $rowNumber,
                        'column' => $cols['score'] ?? "option_{$label}_score",
                        'message' => "Score opsi {$label} wajib berupa angka.",
                    ];
                }

                if ($optDrawing && $optDrawing['error']) {
                    $rowErrors[] = [
                        'row' => $rowNumber,
                        'column' => $optImgColName,
                        'message' => $optDrawing['error'],
                    ];
                }

                $options[] = [
                    'label' => strtoupper($label),
                    'body' => $optBody !== '' ? $optBody : null,
                    'image' => $optImage !== '' ? $optImage : null,
                    'score' => is_numeric($optScoreRaw) ? (int) $optScoreRaw : 0,
                    'explanation' => $optExplanation !== '' ? $optExplanation : null,
                    'sort_order' => $sortOrder++,
                ];
            }

            if (count($options) < 2) {
                $rowErrors[] = ['row' => $rowNumber, 'column' => 'options', 'message' => 'Minimal harus memiliki 2 opsi jawaban.'];
            }

            if (!empty($rowErrors)) {
                array_push($errors, ...$rowErrors);
                continue;
            }

            $seenInFile[$qCode] = true;

            $valid[] = [
                'row' => $rowNumber,
                'q_key' => $qCode,
                'category_id' => $categoriesByCode[$categoryCode],
                'category_code' => $categoryCode,
                'body' => $body,
                'status' => $status,
                'image' => $image !== '' ? $image : null,
                'explanation' => $explanation !== '' ? $explanation : null,
                'options' => $options,
            ];
        }

        return [
            'token' => $token,
            'images_dir' => $extractDir,
            'valid' => $valid,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    /**
     * Commit validated rows into database inside per-question transactions.
     */
    public function commit(array $preview): array
    {
        $imported = 0;
        $skipped = count($preview['skipped'] ?? []);
        $failed = 0;
        $errors = $preview['errors'] ?? [];
        $imagesDir = $preview['images_dir'] ?? null;

        foreach ($preview['valid'] ?? [] as $item) {
            try {
                // Cek ulang di DB sebelum insert
                if (Question::where('q_key', $item['q_key'])->exists()) {
                    $skipped++;
                    continue;
                }

                DB::transaction(function () use ($item, $imagesDir) {
                    $question = Question::create([
                        'q_key' => $item['q_key'],
                        'category_id' => $item['category_id'],
                        'body' => $item['body'],
                        'body_format' => 'text',
                        'image' => $item['image'],
                        'explanation' => $item['explanation'],
                        'status' => $item['status'] ?? 'draft',
                    ]);

                    foreach ($item['options'] as $opt) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'label' => $opt['label'],
                            'body' => $opt['body'],
                            'image' => $opt['image'],
                            'score' => $opt['score'],
                            'explanation' => $opt['explanation'],
                            'sort_order' => $opt['sort_order'],
                        ]);

                        if ($opt['image'] && $imagesDir) {
                            $this->storeImageIfNotExists($imagesDir, $opt['image']);
                        }
                    }

                    if ($item['image'] && $imagesDir) {
                        $this->storeImageIfNotExists($imagesDir, $item['image']);
                    }
                });

                $imported++;
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = [
                    'row' => $item['row'],
                    'column' => 'database',
                    'message' => $e->getMessage(),
                ];
            }
        }

        return [
            'imported' => $imported,
            'skipped' => $skipped,
            'failed' => $failed,
            'errors' => $errors,
        ];
    }

    protected function parseOptionHeaders(array $headers): array
    {
        $options = [];
        foreach ($headers as $header) {
            if (preg_match('/^option_([a-z]+)_(body|score|image|explanation)$/', $header, $m)) {
                $label = $m[1];
                $field = $m[2];
                $options[$label][$field] = $header;
            }
        }

        uksort($options, function ($a, $b) {
            return strlen($a) <=> strlen($b) ?: strcmp($a, $b);
        });

        return $options;
    }

    protected function validateImageFile(string $imagesDir, string $filename): ?string
    {
        $safeName = basename($filename);
        $path = $imagesDir . '/' . $safeName;
        if (!is_file($path)) {
            return "File gambar '{$safeName}' tidak ditemukan di folder images/.";
        }

        $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_IMAGE_EXTENSIONS, true)) {
            return "Tipe gambar '{$safeName}' tidak valid.";
        }

        if (filesize($path) > self::MAX_IMAGE_SIZE_BYTES) {
            return "Ukuran gambar '{$safeName}' melebihi 2MB.";
        }

        return null;
    }

    protected function findDrawing(array $drawingsByCell, int $rowNumber, ?int $colIdx, string $cellValue = ''): ?array
    {
        if ($colIdx === null) {
            return null;
        }

        if (isset($drawingsByCell[$rowNumber][$colIdx])) {
            return $drawingsByCell[$rowNumber][$colIdx];
        }

        // Fallback: gambar di Excel kadang anchor-nya bergeser 1 kolom ke kiri saat "Place over Cells"
        if ($cellValue !== '' && isset($drawingsByCell[$rowNumber][$colIdx - 1])) {
            return $drawingsByCell[$rowNumber][$colIdx - 1];
        }

        return null;
    }

    protected function extractDrawings(string $xlsxPath, string $extractDir): array
    {
        $spreadsheet = IOFactory::load($xlsxPath);
        $sheet = $spreadsheet->getActiveSheet();
        $result = [];

        foreach ($sheet->getDrawingCollection() as $drawing) {
            $coords = $drawing->getCoordinates();
            if (!preg_match('/^([A-Z]+)(\d+)$/i', $coords, $m)) {
                continue;
            }
            $colIndex = Coordinate::columnIndexFromString(strtoupper($m[1])) - 1; // 0-based
            $rowNumber = (int) $m[2];

            $ext = 'png';
            $contents = null;

            if ($drawing instanceof MemoryDrawing) {
                ob_start();
                call_user_func($drawing->getRenderingFunction(), $drawing->getImageResource());
                $contents = ob_get_clean();
                $mime = $drawing->getMimeType();
                $ext = match ($mime) {
                    MemoryDrawing::MIMETYPE_JPEG => 'jpg',
                    MemoryDrawing::MIMETYPE_GIF => 'gif',
                    default => 'png',
                };
            } elseif (method_exists($drawing, 'getPath') && $drawing->getPath()) {
                $path = $drawing->getPath();
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION) ?: 'png');
                $contents = @file_get_contents($path);
            }

            if ($contents === false || $contents === null) {
                continue;
            }

            $filename = "r{$rowNumber}_c{$colIndex}_" . Str::random(8) . ".{$ext}";
            $targetPath = $extractDir . '/' . $filename;
            file_put_contents($targetPath, $contents);

            $error = null;
            if (!in_array($ext, self::ALLOWED_IMAGE_EXTENSIONS, true)) {
                $error = "Tipe gambar '{$filename}' tidak valid.";
            } elseif (strlen($contents) > self::MAX_IMAGE_SIZE_BYTES) {
                $error = "Ukuran gambar '{$filename}' melebihi 2MB.";
            }

            $result[$rowNumber][$colIndex] = [
                'filename' => $filename,
                'error' => $error,
            ];
        }

        $spreadsheet->disconnectWorksheets();

        return $result;
    }

    protected function storeImageIfNotExists(string $imagesDir, string $filename): void
    {
        $safeName = basename($filename);
        $source = $imagesDir . '/' . $safeName;
        $target = 'questions/' . $safeName;

        if (is_file($source) && !Storage::disk('public')->exists($target)) {
            $uploaded = new UploadedFile($source, $safeName, null, null, true);
            Storage::disk('public')->putFileAs('questions', $uploaded, $safeName);
        }
    }
}
