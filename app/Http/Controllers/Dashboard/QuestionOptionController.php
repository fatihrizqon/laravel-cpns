<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\View\View;
use App\Exports\QuestionOptionsExport;
use Illuminate\Http\Request;
use App\Traits\ControllerTrait;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class QuestionOptionController extends Controller
{
    use ControllerTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) : View
    {
        $models = QuestionOption::with(['question'])
                                ->filter($request->get('filters'))
                                ->search($request->get('search'))
                                ->orderBy('id')
                                ->paginate($request->get('per-page', 10))
                                ->appends('query', null)
                                ->withQueryString();

        $labels = QuestionOption::distinct()->orderBy('label')->pluck('label', 'label');
        $scores = QuestionOption::distinct()->orderBy('score')->pluck('score', 'score');

        return view('dashboard.question-options.index', compact('models', 'labels', 'scores'));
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
        $model = empty($id) ? new QuestionOption : $this->findModel(['id' => $id]);
        $questions = Question::orderBy('q_key')->get();

        return view('dashboard.question-options.form', compact('model', 'questions'));
    }

    /**
     * Save the specified resource in storage.
     */
    public function save(Request $request, string $id = null)
    {
        $model = empty($id) ? new QuestionOption : $this->findModel(['id' => $id]);

        $params = $request->all();

        $model->rules(empty($id) ? null : 'update');

        $model->validator($params, empty($id) ? null : 'update')->validate();

        if ($request->ajax()) {
            return;
        }

        $model->autoFill($params);

        $model->saveOrFail();

        return back()->with('success', __('Previous action has been saved.'));
    }

    /**
     * Find the specified resource in storage.
     */
    public function findModel(array $params)
    {
        return QuestionOption::where($params)->firstOrFail();
    }

    /**
     * Export a listing of the resource.
     */
    public function export(Request $request)
    {
        return Excel::download(
            new QuestionOptionsExport($request),
            'question_options_' . now()->format('Ymd_His') . '.xlsx',
        );
    }

    /**
     * Show the import form for question options (loaded via AJAX modal).
     */
    public function importForm()
    {
        return view('dashboard.question-options.import');
    }

    /**
     * Import a listing of the resource.
     */
    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,csv,xls',
        ]);

        $batchId  = (string) \Illuminate\Support\Str::uuid();
        $filename = $request->file('import_file')->getClientOriginalName();

        \App\Models\ImportBatch::create([
            'batch_id'          => $batchId,
            'user_id'           => auth()->id(),
            'module_name'       => 'question-options',
            'original_filename' => $filename,
            'status'            => 'pending',
        ]);

        try {
            Excel::import(new \App\Imports\QuestionOptionsImport($batchId), $request->file('import_file'));
        } catch (\Throwable $e) {
            \Log::error('Synchronous import failed: ' . $e->getMessage());

            $batch = \App\Models\ImportBatch::where('batch_id', $batchId)->first();
            if ($batch) {
                $batch->update(['status' => 'failed', 'error_rows' => 1]);
                \App\Models\ImportError::create([
                    'import_batch_id' => $batchId,
                    'module_name'     => 'question-options',
                    'row_data'        => ['error' => 'File Read Error'],
                    'error_message'   => $e->getMessage(),
                ]);
                $batch->refresh();
                auth()->user()->notify(new \App\Notifications\ImportCompletedNotification($batch));
            }

            return back()->with('error', __('Import failed: :message', ['message' => $e->getMessage()]));
        }

        return back()->with('success', __('File ":filename" is being processed in the background. Check notifications for details.', ['filename' => $filename]));
    }
}
