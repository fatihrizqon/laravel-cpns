<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageQuestion;
use App\Models\PackageSection;
use App\Services\PackageService;
use App\Traits\ControllerTrait;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    use ControllerTrait;

    public function __construct(private PackageService $service)
    {
    }

    public function index(Request $request): View
    {
        $models = Package::filter($request->get('filters'))
            ->search($request->get('search'))
            ->with('sections.category')
            ->withCount('attempts')
            ->latest('id')
            ->paginate($request->get('per-page', 10))
            ->withQueryString();

        $filled = PackageQuestion::whereIn('package_id', $models->pluck('id'))
            ->selectRaw('package_section_id, COUNT(*) as total')
            ->groupBy('package_section_id')
            ->pluck('total', 'package_section_id');

        return view('dashboard.packages.index', compact('models', 'filled'));
    }

    /** Halaman detail paket: isi soal, kelengkapan, dan aksi (isi ulang, publish). */
    public function view(string $id): View
    {
        $package = $this->findModel(['id' => $id]);
        $package->load('sections.category', 'sections.packageQuestions.question');

        return view('dashboard.packages.show', [
            'package' => $package,
            'stats' => $this->service->sectionStats($package),
            'issues' => $this->service->publishIssues($package),
        ]);
    }

    public function form(?string $id = null)
    {
        $model = empty($id) ? new Package : $this->findModel(['id' => $id]);

        $roots = Category::whereIn('code', array_keys(config('exam.composition')))
            ->where('is_scored_root', true)
            ->get()
            ->sortBy(fn ($c) => array_search($c->code, array_keys(config('exam.composition'))))
            ->values();

        // Target saat ini (edit) atau default dari config (buat baru).
        $targets = $model->exists
            ? $model->sections->pluck('target_count', 'category_id')
            : $roots->mapWithKeys(fn ($c) => [$c->id => config('exam.composition')[$c->code]]);

        return view('dashboard.packages.form', [
            'model' => $model,
            'roots' => $roots,
            'targets' => $targets,
            'defaults' => [
                'duration_minutes' => config('exam.duration_minutes'),
                'shuffle_questions' => config('exam.shuffle_questions'),
                'shuffle_options' => config('exam.shuffle_options'),
            ],
        ]);
    }

    public function save(Request $request, ?string $id = null)
    {
        $model = empty($id) ? new Package : $this->findModel(['id' => $id]);

        $params = $request->all();

        $model->validator($params)->validate();

        if ($request->ajax()) {
            return;
        }

        try {
            if ($model->exists) {
                $this->service->update($model, $params);
                $package = $model;
                $message = 'Paket soal berhasil diperbarui.';
            } else {
                $package = $this->service->create($params, $request->user()->id);
                $message = 'Paket soal berhasil dibuat.';
            }
        } catch (DomainException $e) {
            return back()->withInput()->with('danger', $e->getMessage());
        }

        $redirect = redirect()->route('packages.show', $package)->with('success', $message);

        // Bank soal kurang: tetap dibuat, tetapi beri peringatan yang jelas.
        if ($issues = $this->service->publishIssues($package)) {
            $redirect->with('warning', 'Bank soal belum mencukupi: ' . implode(', ', $issues) . '. Paket belum bisa dipublikasikan.');
        }

        return $redirect;
    }

    public function fill(string $id)
    {
        return $this->act($id, function (Package $package) {
            $this->service->fill($package);

            $issues = $this->service->publishIssues($package);

            return $issues
                ? back()->with('warning', 'Masih kurang: ' . implode(', ', $issues) . '. Tambahkan soal ke bank soal lalu isi lagi.')
                : back()->with('success', 'Paket sudah lengkap.');
        });
    }

    public function regenerateSection(string $id, string $section)
    {
        return $this->act($id, function (Package $package) use ($section) {
            $this->service->regenerateSection($package, $package->sections()->findOrFail($section));

            return back()->with('success', 'Soal pada bagian tersebut diacak ulang.');
        });
    }

    public function removeQuestion(string $id, string $item)
    {
        return $this->act($id, function (Package $package) use ($item) {
            $this->service->removeQuestion($package, $package->packageQuestions()->findOrFail($item));

            return back()->with('success', 'Soal dikeluarkan dari paket. Gunakan "Isi kekurangan" untuk menggantinya.');
        });
    }

    public function publish(string $id)
    {
        return $this->act($id, function (Package $package) {
            $this->service->publish($package);

            return back()->with('success', 'Paket dipublikasikan dan siap dikerjakan peserta.');
        });
    }

    public function unpublish(string $id)
    {
        return $this->act($id, function (Package $package) {
            $this->service->unpublish($package);

            return back()->with('success', 'Paket dikembalikan ke draft.');
        });
    }

    public function findModel(array $params)
    {
        return Package::where($params)->firstOrFail();
    }

    /** Jalankan aksi paket; pelanggaran aturan bisnis ditampilkan sebagai alert, bukan error 500. */
    private function act(string $id, callable $callback)
    {
        $package = $this->findModel(['id' => $id]);

        try {
            return $callback($package);
        } catch (DomainException $e) {
            return back()->with('danger', $e->getMessage());
        }
    }
}
