<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Category;
use Illuminate\View\View;
use App\Exports\CategoriesExport;
use Illuminate\Http\Request;
use App\Traits\ControllerTrait;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class CategoryController extends Controller
{
    use ControllerTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) : View
    {
        $models = Category::filter($request->get('filters'))
                          ->search($request->get('search'))
                          ->orderBy('id')
                          ->paginate($request->get('per-page', 10))
                          ->appends('query', null)
                          ->withQueryString();

        return view('dashboard.categories.index', compact('models'));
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
        $model = empty($id) ? new Category : $this->findModel(['id' => $id]);
        $categories = Category::orderBy('code')->get();

        return view('dashboard.categories.form', compact('model', 'categories'));
    }

    /**
     * Save the specified resource in storage.
     */
    public function save(Request $request, string $id = null)
    {
        $model = empty($id) ? new Category : $this->findModel(['id' => $id]);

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
        return Category::where($params)->firstOrFail();
    }

    /**
     * Export a listing of the resource.
     */
    public function export(Request $request)
    {
        return Excel::download(
            new CategoriesExport($request),
            'categories_' . now()->format('Ymd_His') . '.xlsx',
        );
    }

    /**
     * Show the import form for categories (loaded via AJAX modal).
     */
    public function importForm()
    {
        return view('dashboard.categories.import');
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

        // Buat record ImportBatch agar bisa ditampilkan di notifikasi
        \App\Models\ImportBatch::create([
            'batch_id'          => $batchId,
            'user_id'           => auth()->id(),
            'module_name'       => 'categories',
            'original_filename' => $filename,
            'status'            => 'pending',
        ]);

        // Push ke queue
        try {
            Excel::import(new \App\Imports\CategoriesImport($batchId), $request->file('import_file'));
        } catch (\Throwable $e) {
            \Log::error('Synchronous import failed: ' . $e->getMessage());

            $batch = \App\Models\ImportBatch::where('batch_id', $batchId)->first();
            if ($batch) {
                $batch->update(['status' => 'failed', 'error_rows' => 1]);
                \App\Models\ImportError::create([
                    'import_batch_id' => $batchId,
                    'module_name'     => 'categories',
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
