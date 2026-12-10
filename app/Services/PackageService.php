<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Package;
use App\Models\PackageQuestion;
use App\Models\PackageSection;
use App\Models\Question;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PackageService
{
    /**
     * Buat paket draft beserta bagian (subtes) dan langsung isi soal dari bank soal.
     * Bila bank soal kurang, paket tetap dibuat (lihat sectionStats / publishIssues).
     *
     * @param array{title:string,description?:?string,duration_minutes?:int,shuffle_questions?:bool,shuffle_options?:bool,targets?:array<int,int|string|null>} $data
     */
    public function create(array $data, ?int $userId = null): Package
    {
        return DB::transaction(function () use ($data, $userId) {
            $package = Package::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'duration_minutes' => $data['duration_minutes'] ?? config('exam.duration_minutes'),
                'status' => Package::STATUS_DRAFT,
                'shuffle_questions' => (bool) ($data['shuffle_questions'] ?? config('exam.shuffle_questions')),
                'shuffle_options' => (bool) ($data['shuffle_options'] ?? config('exam.shuffle_options')),
                'created_by' => $userId,
            ]);

            $codes = array_keys(config('exam.composition'));
            $roots = Category::whereIn('code', $codes)->where('is_scored_root', true)->get()->keyBy('code');

            $missing = array_values(array_diff($codes, $roots->keys()->all()));
            if ($missing) {
                throw new DomainException(
                    'Kategori subtes belum ada atau belum ditandai sebagai subtes bernilai: ' . implode(', ', $missing) . '.'
                );
            }

            $order = 0;
            foreach (config('exam.composition') as $code => $default) {
                $root = $roots[$code];
                $target = $data['targets'][$root->id] ?? null;

                PackageSection::create([
                    'package_id' => $package->id,
                    'category_id' => $root->id,
                    'target_count' => ($target === null || $target === '') ? $default : (int) $target,
                    'sort_order' => ++$order,
                ]);
            }

            $this->fill($package);

            return $package;
        });
    }

    /**
     * Ubah pengaturan paket (hanya draft). Target yang dikecilkan memangkas soal
     * paling belakang; target yang dibesarkan diisi dari bank soal.
     */
    public function update(Package $package, array $data): Package
    {
        $this->guardDraft($package);

        return DB::transaction(function () use ($package, $data) {
            $package->update([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'duration_minutes' => $data['duration_minutes'],
                'shuffle_questions' => (bool) ($data['shuffle_questions'] ?? false),
                'shuffle_options' => (bool) ($data['shuffle_options'] ?? false),
            ]);

            foreach ($package->sections as $section) {
                $target = $data['targets'][$section->category_id] ?? null;
                if ($target === null || $target === '') {
                    continue;
                }

                $section->update(['target_count' => (int) $target]);
                $this->trim($section);
            }

            $this->fill($package->refresh());

            return $package;
        });
    }

    /**
     * Isi kekurangan soal pada semua bagian (atau satu bagian) dari bank soal.
     * Soal yang paling jarang dipakai paket lain diprioritaskan, sisanya acak.
     */
    public function fill(Package $package, ?PackageSection $only = null, array $exclude = []): void
    {
        $this->guardDraft($package);

        $sections = $only ? collect([$only]) : $package->sections()->get();

        foreach ($sections as $section) {
            $missing = $section->target_count - $section->packageQuestions()->count();
            if ($missing <= 0) {
                continue;
            }

            $taken = PackageQuestion::where('package_id', $package->id)->pluck('question_id')->all();

            $ids = $this->eligible($section->category_id)
                ->whereNotIn('questions.id', array_merge($taken, $exclude))
                ->withCount('packageQuestions')
                ->orderBy('package_questions_count')
                ->inRandomOrder()
                ->limit($missing)
                ->pluck('questions.id');

            $position = (int) $section->packageQuestions()->max('position');

            foreach ($ids as $questionId) {
                PackageQuestion::create([
                    'package_id' => $package->id,
                    'package_section_id' => $section->id,
                    'question_id' => $questionId,
                    'position' => ++$position,
                ]);
            }
        }
    }

    /** Kosongkan satu bagian lalu isi ulang; soal lama dihindari sebisa mungkin. */
    public function regenerateSection(Package $package, PackageSection $section): void
    {
        $this->guardDraft($package);

        DB::transaction(function () use ($package, $section) {
            $old = $section->packageQuestions()->pluck('question_id')->all();
            $section->packageQuestions()->delete();

            $this->fill($package, $section, $old);
            $this->fill($package, $section); // bank sempit: boleh memakai ulang soal lama
        });
    }

    public function removeQuestion(Package $package, PackageQuestion $item): void
    {
        $this->guardDraft($package);

        DB::transaction(function () use ($item) {
            $section = $item->section;
            $item->delete();
            $this->renumber($section);
        });
    }

    /** Statistik per bagian: target, terisi, kurang, dan stok bank soal yang masih bisa dipakai. */
    public function sectionStats(Package $package): Collection
    {
        $package->loadMissing('sections.category');

        $counts = PackageQuestion::where('package_id', $package->id)
            ->selectRaw('package_section_id, COUNT(*) as total')
            ->groupBy('package_section_id')
            ->pluck('total', 'package_section_id');

        $taken = PackageQuestion::where('package_id', $package->id)->pluck('question_id')->all();

        return $package->sections->map(function (PackageSection $section) use ($counts, $taken) {
            $filled = (int) ($counts[$section->id] ?? 0);

            return [
                'section' => $section,
                'target' => $section->target_count,
                'filled' => $filled,
                'missing' => max(0, $section->target_count - $filled),
                'available' => $this->eligible($section->category_id)->whereNotIn('questions.id', $taken)->count(),
            ];
        });
    }

    /** Daftar alasan paket belum boleh dipublikasikan (kosong = siap). */
    public function publishIssues(Package $package): array
    {
        $stats = $this->sectionStats($package);
        $issues = [];

        if ($stats->isEmpty()) {
            return ['Paket belum memiliki bagian subtes.'];
        }

        foreach ($stats as $row) {
            if ($row['missing'] > 0) {
                $issues[] = sprintf('%s %d/%d', $row['section']->category->code ?? '?', $row['filled'], $row['target']);
            }
        }

        if ($stats->sum('filled') === 0 && !$issues) {
            $issues[] = 'Paket belum memiliki soal.';
        }

        return $issues;
    }

    public function publish(Package $package): void
    {
        $this->guardDraft($package);

        if ($issues = $this->publishIssues($package)) {
            throw new DomainException('Paket belum lengkap: ' . implode(', ', $issues) . '.');
        }

        $package->update(['status' => Package::STATUS_PUBLISHED, 'published_at' => now()]);
    }

    public function unpublish(Package $package): void
    {
        if ($package->attempts()->exists()) {
            throw new DomainException('Paket sudah pernah dikerjakan peserta dan tidak bisa dikembalikan ke draft.');
        }

        $package->update(['status' => Package::STATUS_DRAFT, 'published_at' => null]);
    }

    /**
     * Soal yang boleh masuk paket: terbit, milik subtes tersebut, punya >= 2 opsi
     * dan minimal satu opsi bernilai.
     */
    public function eligible(int $scoredRootId): Builder
    {
        return Question::query()
            ->where('questions.status', 'published')
            ->where('questions.scored_root_id', $scoredRootId)
            ->has('options', '>=', 2)
            ->whereHas('options', fn ($q) => $q->where('score', '>', 0));
    }

    private function trim(PackageSection $section): void
    {
        $excess = $section->packageQuestions()->count() - $section->target_count;
        if ($excess <= 0) {
            return;
        }

        $ids = $section->packageQuestions()->orderByDesc('position')->limit($excess)->pluck('id');
        PackageQuestion::whereIn('id', $ids)->delete();
    }

    private function renumber(PackageSection $section): void
    {
        $position = 0;
        foreach ($section->packageQuestions()->orderBy('position')->get() as $item) {
            $item->update(['position' => ++$position]);
        }
    }

    private function guardDraft(Package $package): void
    {
        if (!$package->isDraft()) {
            throw new DomainException('Paket yang sudah dipublikasikan tidak bisa diubah. Kembalikan ke draft terlebih dahulu.');
        }
    }
}
