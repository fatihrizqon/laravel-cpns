<?php

namespace App\Services;

use App\Exceptions\AttemptClosedException;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\AttemptScore;
use App\Models\Category;
use App\Models\Package;
use App\Models\User;
use DomainException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttemptService
{
    public function __construct(private PackageService $packages)
    {
    }

    /**
     * Mulai ujian, atau lanjutkan attempt yang masih berjalan.
     * Semua soal dibekukan ke attempt_answers saat ini (urutan soal/opsi tetap walau di-refresh).
     */
    public function start(User $user, Package $package): Attempt
    {
        if (!$package->isPublished()) {
            throw new DomainException('Paket soal belum dipublikasikan.');
        }

        if ($issues = $this->packages->publishIssues($package)) {
            throw new DomainException('Paket belum lengkap: ' . implode(', ', $issues) . '.');
        }

        $ongoing = Attempt::where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->where('status', Attempt::ONGOING)
            ->first();

        if ($ongoing) {
            if ($ongoing->expires_at->isFuture()) {
                return $ongoing;
            }
            $this->finalize($ongoing, Attempt::EXPIRED);
        }

        try {
            return DB::transaction(fn () => $this->createAttempt($user, $package));
        } catch (UniqueConstraintViolationException) {
            // Tombol Mulai ditekan dua kali: pakai attempt yang sudah terbentuk.
            return Attempt::where('user_id', $user->id)
                ->where('package_id', $package->id)
                ->where('status', Attempt::ONGOING)
                ->firstOrFail();
        }
    }

    private function createAttempt(User $user, Package $package): Attempt
    {
        $now = now();

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'started_at' => $now,
            'expires_at' => $now->copy()->addMinutes($package->duration_minutes),
            'status' => Attempt::ONGOING,
        ]);

        $sections = $package->sections()
            ->with(['packageQuestions.question.options'])
            ->get();

        $position = 0;
        $rows = [];

        foreach ($sections as $section) {
            $items = $section->packageQuestions;
            if ($package->shuffle_questions) {
                // Soal yang berbagi satu stimulus (bacaan/data) diacak sebagai satu kelompok
                // supaya tetap berurutan.
                $items = $items
                    ->groupBy(fn ($i) => $i->question->stimulus_id ? 's' . $i->question->stimulus_id : 'q' . $i->question_id)
                    ->shuffle()
                    ->flatten(1);
            }

            foreach ($items as $item) {
                $options = $item->question->options->sortBy([['sort_order', 'asc'], ['label', 'asc']]);
                if ($package->shuffle_options) {
                    $options = $options->shuffle();
                }

                $rows[] = [
                    'attempt_id' => $attempt->id,
                    'question_id' => $item->question_id,
                    'scored_root_id' => $section->category_id,
                    'position' => ++$position,
                    'option_order' => json_encode($options->pluck('id')->values()->all()),
                    'option_scores' => json_encode($options->mapWithKeys(fn ($o) => [$o->id => (int) $o->score])->all()),
                    'is_flagged' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            AttemptAnswer::insert($chunk);
        }

        return $attempt;
    }

    /**
     * Simpan jawaban / tanda ragu-ragu. $changes boleh berisi 'option_id' (null = hapus jawaban)
     * dan/atau 'is_flagged'.
     */
    public function saveAnswer(Attempt $attempt, int $questionId, array $changes): AttemptAnswer
    {
        $result = DB::transaction(function () use ($attempt, $questionId, $changes) {
            $locked = Attempt::whereKey($attempt->id)->lockForUpdate()->firstOrFail();
            $deadline = $locked->expires_at->copy()->addSeconds((int) config('exam.grace_seconds', 5));

            if (!$locked->isOngoing() || now()->greaterThan($deadline)) {
                if ($locked->isOngoing()) {
                    $this->finalize($locked, Attempt::EXPIRED);
                }
                return null;
            }

            $answer = AttemptAnswer::where('attempt_id', $locked->id)
                ->where('question_id', $questionId)
                ->firstOrFail();

            if (array_key_exists('option_id', $changes)) {
                $optionId = $changes['option_id'];

                if ($optionId !== null && !in_array((int) $optionId, $answer->option_order ?? [], true)) {
                    throw ValidationException::withMessages(['option_id' => 'Opsi tidak valid untuk soal ini.']);
                }

                $answer->option_id = $optionId;
                $answer->answered_at = $optionId === null ? null : now();
            }

            if (array_key_exists('is_flagged', $changes)) {
                $answer->is_flagged = (bool) $changes['is_flagged'];
            }

            $answer->save();

            return $answer;
        });

        if ($result === null) {
            throw new AttemptClosedException('Waktu ujian sudah habis.');
        }

        return $result;
    }

    /** Selesaikan attempt (idempotent): hitung skor, snapshot passing grade, tutup attempt. */
    public function finalize(Attempt $attempt, string $status = Attempt::SUBMITTED): Attempt
    {
        return DB::transaction(function () use ($attempt, $status) {
            $locked = Attempt::whereKey($attempt->id)->lockForUpdate()->firstOrFail();

            if (!$locked->isOngoing()) {
                return $locked;
            }

            $answers = AttemptAnswer::where('attempt_id', $locked->id)->get();

            $totals = [];
            foreach ($answers as $answer) {
                // Skor dari snapshot saat ujian dimulai (bukan skor opsi saat ini).
                $snapshot = $answer->option_scores ?? [];
                $obtained = $answer->option_id ? (int) ($snapshot[$answer->option_id] ?? 0) : 0;
                $answer->update(['score_obtained' => $obtained]);

                $root = $answer->scored_root_id;
                $totals[$root]['score'] = ($totals[$root]['score'] ?? 0) + $obtained;
                $totals[$root]['max'] = ($totals[$root]['max'] ?? 0) + (int) ($snapshot ? max($snapshot) : 0);
            }

            $grades = Category::whereIn('id', array_keys($totals))->pluck('passing_grade', 'id');

            $allPassed = true;
            foreach ($totals as $categoryId => $t) {
                $grade = $grades[$categoryId] ?? null;
                $passed = $grade === null || $t['score'] >= $grade;
                $allPassed = $allPassed && $passed;

                AttemptScore::create([
                    'attempt_id' => $locked->id,
                    'category_id' => $categoryId,
                    'score' => $t['score'],
                    'max_score' => $t['max'],
                    'passing_grade' => $grade,
                    'passed' => $passed,
                ]);
            }

            $locked->update([
                'status' => $status,
                'finished_at' => $status === Attempt::EXPIRED ? $locked->expires_at : now(),
                'score_total' => array_sum(array_column($totals, 'score')),
                'max_score' => array_sum(array_column($totals, 'max')),
                'is_passed' => $allPassed,
            ]);

            return $locked;
        });
    }

    /** Tutup semua attempt yang sudah lewat batas waktu (dipanggil scheduler). */
    public function finalizeExpired(): int
    {
        $grace = (int) config('exam.grace_seconds', 5);
        $count = 0;

        Attempt::where('status', Attempt::ONGOING)
            ->where('expires_at', '<', now()->subSeconds($grace))
            ->each(function (Attempt $attempt) use (&$count) {
                $this->finalize($attempt, Attempt::EXPIRED);
                $count++;
            });

        return $count;
    }

    /**
     * Data layar ujian. Sengaja TIDAK memuat skor opsi maupun pembahasan
     * supaya tidak bocor lewat network inspector.
     */
    public function examPayload(Attempt $attempt): array
    {
        $answers = $attempt->answers()
            ->with(['question.stimulus', 'question.options', 'scoredRoot'])
            ->get();

        $questions = $answers->map(function (AttemptAnswer $a) {
            $byId = $a->question->options->keyBy('id');
            $options = [];

            foreach (($a->option_order ?? []) as $i => $optionId) {
                if ($option = $byId->get($optionId)) {
                    $options[] = [
                        'id' => $option->id,
                        'label' => chr(65 + $i),
                        'body' => $option->body,
                        'image' => $option->image,
                    ];
                }
            }

            $stimulus = $a->question->stimulus;

            return [
                'id' => $a->question_id,
                'position' => $a->position,
                'section' => $a->scoredRoot?->code,
                'body' => $a->question->body,
                'body_format' => $a->question->body_format,
                'image' => $a->question->image,
                'stimulus' => $stimulus ? [
                    'title' => $stimulus->title,
                    'body' => $stimulus->body,
                    'body_format' => $stimulus->body_format,
                    'image' => $stimulus->image,
                ] : null,
                'options' => $options,
                'option_id' => $a->option_id,
                'is_flagged' => $a->is_flagged,
            ];
        })->values()->all();

        return [
            'attempt_id' => $attempt->id,
            'seconds_left' => $attempt->secondsLeft(),
            'questions' => $questions,
        ];
    }
}
