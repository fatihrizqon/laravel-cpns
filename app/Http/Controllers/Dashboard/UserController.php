<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Company;
use App\Models\User;
use Illuminate\View\View;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use App\Traits\ControllerTrait;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    use ControllerTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) : View
    {
        $company = Company::current();

        $models = User::when($company, fn ($q) => $q->where('company_id', $company->id))
                      ->when(!$company, fn ($q) => $q->whereRaw('1 = 0'))
                      ->filter($request->get('filters'))
                      ->search($request->get('search'))
                      ->orderBy('id')
                      ->paginate($request->get('per-page', 10))
                      ->appends('query', null)
                      ->withQueryString();

        return view('dashboard.users.index', compact('models'));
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
        $model = empty($id) ? new User : $this->findModel(['id' => $id]);

        return view('dashboard.users.form', compact('model'));
    }

    /**
     * Save the specified resource in storage.
     */
    public function save(Request $request, string $id = null)
    {
        $model = empty($id) ? new User : $this->findModel(['id' => $id]);

        $params = $request->all();

        $model->rules(empty($id) ? null : 'update');

        $model->validator($params, empty($id) ? null : 'update')->validate();

        if ($request->ajax()) {
            return;
        }

        $model->autoFill($params);

        if (empty($id) && ($company = Company::current())) {
            $model->company_id = $company->id;
        }

        $model->saveOrFail();

        return back()->with('success', __('Previous action has been saved.'));
    }

    /**
     * Find the specified resource in storage.
     */
    public function findModel(array $params)
    {
        return User::where($params)->firstOrFail();
    }

    public function lock(string $id){
        $model = $this->findModel(['id' => $id]);
        $model->status = 0;
        $model->save();
        return redirect()->back()->with('warning', __('Selected record has been locked.'));
    }

    public function unlock(string $id){
        $model = $this->findModel(['id' => $id]);
        $model->status = 1;
        $model->save();
        return redirect()->back()->with('info', __('Selected record has been unlocked.'));
    }

    /**
     * Export a listing of the resource.
     */
    public function export(Request $request)
    {
        return Excel::download(
            new UsersExport($request),
            'users_' . now()->format('Ymd_His') . '.xlsx',
        );
    }
    /**
     * Show the import form for users (loaded via AJAX modal).
     */
    public function importForm()
    {
        return view('dashboard.users.import');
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
            'module_name'       => 'users',
            'original_filename' => $filename,
            'status'            => 'pending',
        ]);

        // Push ke queue
        try {
            Excel::import(new \App\Imports\UsersImport($batchId), $request->file('import_file'));
        } catch (\Throwable $e) {
            \Log::error('Synchronous import failed: ' . $e->getMessage());

            $batch = \App\Models\ImportBatch::where('batch_id', $batchId)->first();
            if ($batch) {
                $batch->update(['status' => 'failed', 'error_rows' => 1]);
                \App\Models\ImportError::create([
                    'import_batch_id' => $batchId,
                    'module_name'     => 'users',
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
