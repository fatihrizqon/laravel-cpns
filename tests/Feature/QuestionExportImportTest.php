<?php

namespace Tests\Feature;

use App\Exports\QuestionsExport;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use App\Services\QuestionImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class QuestionExportImportTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->category = Category::create([
            'code' => 'TWK',
            'name' => 'Tes Wawasan Kebangsaan',
        ]);
    }

    protected function makeXlsxUpload(array $rows, string $filename = 'test.xlsx'): UploadedFile
    {
        $tmpPath = sys_get_temp_dir() . '/' . uniqid('q_import_', true) . '.xlsx';
        $export = new class($rows) implements FromArray, \Maatwebsite\Excel\Concerns\WithStrictNullComparison {
            public function __construct(private array $rows) {}
            public function array(): array { return $this->rows; }
        };

        $binary = Excel::raw($export, \Maatwebsite\Excel\Excel::XLSX);
        file_put_contents($tmpPath, $binary);

        return new UploadedFile($tmpPath, $filename, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    public function test_import_new_data_with_more_than_five_options(): void
    {
        $rows = [
            [
                'question_code', 'category', 'body', 'image', 'explanation',
                'option_a_body', 'option_a_score', 'option_b_body', 'option_b_score',
                'option_c_body', 'option_c_score', 'option_d_body', 'option_d_score',
                'option_e_body', 'option_e_score', 'option_f_body', 'option_f_score',
            ],
            [
                'TWK-001', 'TWK', 'Soal dengan 6 opsi?', '', 'Pembahasan',
                'Opsi A', 5, 'Opsi B', 0, 'Opsi C', 0, 'Opsi D', 0, 'Opsi E', 0, 'Opsi F', 0,
            ],
        ];

        $service = app(QuestionImportService::class);
        $preview = $service->preparePreview($this->makeXlsxUpload($rows));

        $this->assertCount(1, $preview['valid']);
        $this->assertCount(0, $preview['errors']);

        $summary = $service->commit($preview);
        $this->assertSame(1, $summary['imported']);

        $question = Question::where('q_key', 'TWK-001')->first();
        $this->assertNotNull($question);
        $this->assertSame(6, $question->options()->count());
        $this->assertSame('F', $question->options()->orderBy('sort_order', 'desc')->first()->label);
    }

    public function test_import_skips_duplicate_in_database_and_in_file(): void
    {
        Question::create([
            'q_key' => 'TWK-EXISTING',
            'category_id' => $this->category->id,
            'body' => 'Existing question',
            'status' => 'draft',
        ]);

        $rows = [
            ['question_code', 'category', 'body', 'option_a_body', 'option_a_score', 'option_b_body', 'option_b_score'],
            ['TWK-EXISTING', 'TWK', 'Duplicate DB', 'A', 5, 'B', 0],
            ['TWK-NEW', 'TWK', 'First valid', 'A', 5, 'B', 0],
            ['TWK-NEW', 'TWK', 'Duplicate in file', 'A', 5, 'B', 0],
        ];

        $service = app(QuestionImportService::class);
        $preview = $service->preparePreview($this->makeXlsxUpload($rows));

        $this->assertCount(1, $preview['valid']);
        $this->assertCount(2, $preview['skipped']);
        $this->assertCount(0, $preview['errors']);

        $summary = $service->commit($preview);
        $this->assertSame(1, $summary['imported']);
        $this->assertSame(2, $summary['skipped']);
        $this->assertSame('First valid', Question::where('q_key', 'TWK-NEW')->first()->body);
    }

    public function test_import_mixed_valid_and_error_rows(): void
    {
        $rows = [
            ['question_code', 'category', 'body', 'option_a_body', 'option_a_score', 'option_b_body', 'option_b_score'],
            ['TWK-VALID', 'TWK', 'Valid question', 'A', 5, 'B', 0],
            ['', 'TWK', 'Missing code', 'A', 5, 'B', 0],
            ['TWK-BAD-SCORE', 'TWK', 'Bad score', 'A', 'abc', 'B', 0],
            ['TWK-ONE-OPT', 'TWK', 'Only 1 option', 'A', 5, '', ''],
        ];

        $service = app(QuestionImportService::class);
        $preview = $service->preparePreview($this->makeXlsxUpload($rows));

        $this->assertCount(1, $preview['valid']);
        $this->assertNotEmpty($preview['errors']);

        $summary = $service->commit($preview);
        $this->assertSame(1, $summary['imported']);
        $this->assertTrue(Question::where('q_key', 'TWK-VALID')->exists());
        $this->assertFalse(Question::where('q_key', 'TWK-BAD-SCORE')->exists());
    }

    public function test_export_then_import_into_empty_database(): void
    {
        $q = Question::create([
            'q_key' => 'TWK-EXP-1',
            'category_id' => $this->category->id,
            'body' => 'Exported question?',
            'explanation' => 'Explanation',
            'status' => 'draft',
        ]);
        QuestionOption::create(['question_id' => $q->id, 'label' => 'A', 'body' => 'Opt A', 'score' => 5, 'sort_order' => 1]);
        QuestionOption::create(['question_id' => $q->id, 'label' => 'B', 'body' => 'Opt B', 'score' => 0, 'sort_order' => 2]);

        $binary = Excel::raw(new QuestionsExport(), \Maatwebsite\Excel\Excel::XLSX);
        $tmpPath = sys_get_temp_dir() . '/' . uniqid('q_exp_', true) . '.xlsx';
        file_put_contents($tmpPath, $binary);

        // Kosongkan tabel questions & question_options
        QuestionOption::query()->delete();
        Question::query()->delete();
        $this->assertSame(0, Question::count());

        $upload = new UploadedFile($tmpPath, 'exported.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
        $service = app(QuestionImportService::class);
        $preview = $service->preparePreview($upload);
        $summary = $service->commit($preview);

        $this->assertSame(1, $summary['imported']);
        $restored = Question::where('q_key', 'TWK-EXP-1')->first();
        $this->assertNotNull($restored);
        $this->assertSame(2, $restored->options()->count());
    }
}
