<?php

namespace App\Http\Controllers\Exam;

use App\Exceptions\AttemptClosedException;
use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Package;
use App\Services\AttemptService;
use App\Services\PackageService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExamController extends Controller
{
    public function __construct(private AttemptService $attempts)
    {
    }

    /** Daftar paket yang bisa dikerjakan + riwayat attempt milik peserta. */
    public function index(Request $request, PackageService $packages)
    {
        $user = $request->user();

        $list = Package::where('status', Package::STATUS_PUBLISHED)
            ->with('sections.category')
            ->latest('published_at')
            ->get();

        $mine = Attempt::where('user_id', $user->id)
            ->whereIn('package_id', $list->pluck('id'))
            ->latest('id')
            ->get()
            ->groupBy('package_id');

        return view('exam.index', compact('list', 'mine'));
    }

    public function start(Request $request, Package $package)
    {
        try {
            $attempt = $this->attempts->start($request->user(), $package);
        } catch (DomainException $e) {
            return back()->with('danger', $e->getMessage());
        }

        return redirect()->route('exam.take', $attempt);
    }

    public function take(Attempt $attempt)
    {
        Gate::authorize('view', $attempt);

        if ($attempt->isOngoing() && $attempt->expires_at->isPast()) {
            $this->attempts->finalize($attempt, Attempt::EXPIRED);
            $attempt->refresh();
        }

        if (!$attempt->isOngoing()) {
            return redirect()->route('exam.result', $attempt);
        }

        $attempt->load('package');

        return view('exam.take', [
            'attempt' => $attempt,
            'payload' => $this->attempts->examPayload($attempt),
        ]);
    }

    /** Autosave jawaban / tanda ragu-ragu (JSON). */
    public function answer(Request $request, Attempt $attempt): JsonResponse
    {
        Gate::authorize('update', $attempt);

        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'option_id' => ['nullable', 'integer'],
            'is_flagged' => ['nullable', 'boolean'],
        ]);

        $changes = [];
        if ($request->exists('option_id')) {
            $changes['option_id'] = $data['option_id'] ?? null;
        }
        if ($request->exists('is_flagged')) {
            $changes['is_flagged'] = (bool) $data['is_flagged'];
        }

        try {
            $this->attempts->saveAnswer($attempt, (int) $data['question_id'], $changes);
        } catch (AttemptClosedException) {
            return response()->json([
                'closed' => true,
                'redirect' => route('exam.result', $attempt),
            ], 409);
        }

        return response()->json(['ok' => true, 'seconds_left' => $attempt->secondsLeft()]);
    }

    public function submit(Attempt $attempt)
    {
        Gate::authorize('update', $attempt);

        $this->attempts->finalize(
            $attempt,
            $attempt->expires_at->isPast() ? Attempt::EXPIRED : Attempt::SUBMITTED
        );

        return redirect()->route('exam.result', $attempt);
    }

    public function result(Request $request, Attempt $attempt)
    {
        Gate::authorize('view', $attempt);

        if ($attempt->isOngoing()) {
            return redirect()->route('exam.take', $attempt);
        }

        $attempt->load([
            'package',
            'scores.category',
            'answers.question.options',
            'answers.question.stimulus',
            'answers.scoredRoot',
        ]);

        $sectionFilter = $request->get('section');
        $answers = $attempt->answers->sortBy('position')
            ->when($sectionFilter, fn ($c) => $c->filter(fn ($a) => $a->scoredRoot?->code === $sectionFilter))
            ->values();

        return view('exam.result', compact('attempt', 'answers', 'sectionFilter'));
    }

    public function download(Request $request, Attempt $attempt)
    {
        Gate::authorize('view', $attempt);

        if ($attempt->isOngoing()) {
            return redirect()->route('exam.take', $attempt);
        }

        $sectionFilter = $request->get('section');
        $suffix = $sectionFilter ? '_' . strtolower($sectionFilter) : '';
        $filename = 'hasil_ujian_' . \Illuminate\Support\Str::slug($attempt->package->title) . '_' . $attempt->id . $suffix . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\AttemptResultExport($attempt, $sectionFilter),
            $filename
        );
    }

    public function downloadPdf(Request $request, Attempt $attempt)
    {
        Gate::authorize('view', $attempt);

        if ($attempt->isOngoing()) {
            return redirect()->route('exam.take', $attempt);
        }

        $attempt->load([
            'user',
            'package',
            'scores.category',
            'answers.question.options',
            'answers.question.stimulus',
            'answers.scoredRoot',
        ]);

        $sectionFilter = $request->get('section');
        $answers = $attempt->answers->sortBy('position')
            ->when($sectionFilter, fn ($c) => $c->filter(fn ($a) => $a->scoredRoot?->code === $sectionFilter))
            ->values();

        return view('exam.result-pdf', compact('attempt', 'answers', 'sectionFilter'));
    }
}
