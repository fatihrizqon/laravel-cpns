<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Stimulus;
use Illuminate\View\View;
use App\Exports\QuestionsExport;
use Illuminate\Http\Request;
use App\Traits\ControllerTrait;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class QuestionController extends Controller
{
    use ControllerTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) : View
    {
        $models = Question::with(['category', 'scoredRoot', 'stimulus'])
                          ->filter($request->get('filters'))
                          ->search($request->get('search'))
                          ->orderBy('id')
                          ->paginate($request->get('per-page', 10))
                          ->appends('query', null)
                          ->withQueryString();

        $choices = Category::orderBy('code')->get(['id', 'code', 'name', 'is_scored_root']);
        $categories = $choices->mapWithKeys(fn ($category) => [$category->id => $category->code.' - '.$category->name]);
        $subtests = $categories->only($choices->where('is_scored_root', true)->modelKeys());
        $difficulties = Question::whereNotNull('difficulty')->where('difficulty', '!=', '')
            ->distinct()->orderBy('difficulty')->pluck('difficulty', 'difficulty');

        return view('dashboard.questions.index', compact('models', 'categories', 'subtests', 'difficulties'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $model = $this->findModel(['id' => $id]);
        return $model;
    }

    /**
     * Show the form for the specified resource.
     */
    public function form(string $id = null)
    {
        $model = empty($id) ? new Question : $this->findModel(['id' => $id]);
        $categories = Category::orderBy('code')->get();
        $stimuli = Stimulus::orderBy('s_key')->get();

        return view('dashboard.questions.form', compact('model', 'categories', 'stimuli'));
    }

    /**
     * Save the specified resource in storage.
     */
    public function save(Request $request, string $id = null)
    {
        $model = empty($id) ? new Question : $this->findModel(['id' => $id]);

        $params = $request->except('image');

        $model->rules(empty($id) ? null : 'update');

        $model->validator($params, empty($id) ? null : 'update')->validate();

        if ($request->hasFile('image')) {
            $request->validate(['image' => ['image', 'max:2048']]);
        }

        if ($request->ajax()) {
            return;
        }

        $model->autoFill($params);

        if ($request->hasFile('image')) {
            $path = \Illuminate\Support\Facades\Storage::disk('public')->putFile('questions', $request->file('image'));
            $model->image = basename($path);
        }

        $model->saveOrFail();

        return back()->with('success', __('Previous action has been saved.'));
    }

    /**
     * Show the answer options page form for a question.
     */
    public function optionsForm(string $id): View
    {
        $question = $this->findModel(['id' => $id]);
        $options = $question->options()->orderBy('sort_order')->orderBy('label')->get();

        if ($options->isEmpty()) {
            $options = collect(['A', 'B', 'C', 'D', 'E'])->map(fn ($label, $index) => new QuestionOption([
                'label' => $label,
                'score' => 0,
                'sort_order' => $index + 1,
            ]));
        }

        return view('dashboard.questions.options', compact('question', 'options'));
    }

    /**
     * Save all answer options for a question.
     */
    public function saveOptions(Request $request, string $id)
    {
        $question = $this->findModel(['id' => $id]);

        $validated = $request->validate([
            'options' => ['required', 'array', 'min:1'],
            'options.*.id' => ['nullable', 'integer'],
            'options.*.label' => ['required', 'string', 'max:2', 'distinct'],
            'options.*.body' => ['nullable', 'string'],
            'options.*.image' => ['nullable', 'string', 'max:255'],
            'options.*.image_file' => ['nullable', 'image', 'max:2048'],
            'options.*.score' => ['nullable', 'integer', 'min:0', 'max:255'],
            'options.*.explanation' => ['nullable', 'string'],
            'options.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:255'],
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($question, $validated, $request) {
            $submittedIds = collect($validated['options'])->pluck('id')->filter()->all();
            $question->options()->whereNotIn('id', $submittedIds)->delete();

            // Hindari bentrok unique (question_id, label) saat menukar label antar opsi (maks 2 karakter sesuai schema)
            $question->options()->whereIn('id', $submittedIds)->get()->values()->each(function ($opt, $i) {
                $opt->update(['label' => '_' . base_convert((string) $i, 10, 36)]);
            });

            foreach ($validated['options'] as $index => $row) {
                $option = !empty($row['id'])
                    ? QuestionOption::where('question_id', $question->id)->find($row['id'])
                    : null;

                if (!$option) {
                    $option = new QuestionOption(['question_id' => $question->id]);
                }

                $imageName = $row['image'] ?? null;
                if ($request->hasFile("options.{$index}.image_file")) {
                    $path = \Illuminate\Support\Facades\Storage::disk('public')->putFile('questions', $request->file("options.{$index}.image_file"));
                    $imageName = basename($path);
                }

                $option->fill([
                    'label' => strtoupper(trim($row['label'])),
                    'body' => $row['body'] ?? null,
                    'image' => $imageName,
                    'score' => $row['score'] ?? 0,
                    'explanation' => $row['explanation'] ?? null,
                    'sort_order' => $row['sort_order'] ?? ($index + 1),
                ]);
                $option->saveOrFail();
            }
        });

        return redirect()->route('questions.options.form', $question->id)
            ->with('success', __('Previous action has been saved.'));
    }

    /**
     * Find the specified resource in storage.
     */
    public function findModel(array $params)
    {
        return Question::where($params)->firstOrFail();
    }

    /**
     * Export a listing of the resource.
     */
    public function export(Request $request)
    {
        return Excel::download(
            new QuestionsExport($request),
            'questions_' . now()->format('Ymd_His') . '.xlsx',
        );
    }

    /**
     * Download import template (.xlsx) with 1 example row (A-E).
     */
    public function template()
    {
        return Excel::download(
            new QuestionsExport(null, true),
            'questions_template.xlsx',
        );
    }

    /**
     * Show the import form for questions (loaded via AJAX modal).
     */
    public function importForm()
    {
        return view('dashboard.questions.import');
    }

    /**
     * Upload, validate, and show preview before confirming import.
     */
    public function import(Request $request, \App\Services\QuestionImportService $importService)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx',
        ]);

        try {
            $preview = $importService->preparePreview($request->file('import_file'));
            session()->put("question_import_{$preview['token']}", $preview);

            return view('dashboard.questions.import-preview', compact('preview'));
        } catch (\Throwable $e) {
            return back()->with('error', __('Import failed: :message', ['message' => $e->getMessage()]));
        }
    }

    /**
     * Confirm and commit validated import rows.
     */
    public function confirmImport(Request $request, \App\Services\QuestionImportService $importService)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $token = $request->input('token');
        $preview = session()->pull("question_import_{$token}");

        if (!$preview) {
            return redirect()->route('questions.index')
                ->with('error', 'Sesi preview import sudah kedaluwarsa. Silakan upload ulang.');
        }

        $summary = $importService->commit($preview);

        return redirect()->route('questions.index')
            ->with('success', "Import selesai: {$summary['imported']} berhasil, {$summary['skipped']} dilewati, {$summary['failed']} gagal.")
            ->with('import_summary', $summary);
    }
}
