<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Package;
use App\Models\Question;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard.index', [
            'stats' => $this->getUserStats(),
            'chartData' => $this->getChartData(),
        ]);
    }

    private function getUserStats(): array
    {
        $now = CarbonImmutable::now();
        $lastMonth = $now->subMonthNoOverflow();

        $statConfigs = [
            'total_questions' => [
                'label' => __('Total Questions'),
                'color' => 'blue',
                'icon' => 'help-circle',
                'query' => Question::query(),
            ],
            'published_packages' => [
                'label' => __('Published Packages'),
                'color' => 'yellow',
                'icon' => 'package',
                'query' => Package::where('status', 'published'),
            ],
            'total_exams' => [
                'label' => __('Total Exams'),
                'color' => 'green',
                'icon' => 'clipboard-check',
                'query' => Attempt::whereNotNull('finished_at'),
            ],
        ];

        $stats = [];

        foreach ($statConfigs as $key => $config) {
            $total = $config['query']->count();
            $lastMonthTotal = (clone $config['query'])
                ->whereBetween('created_at', [$lastMonth->startOfMonth(), $lastMonth->endOfMonth()])
                ->count();
            
            $diff = $total - $lastMonthTotal;
            $growth = $lastMonthTotal > 0 ? round(($diff / $lastMonthTotal) * 100, 1) : ($total > 0 ? 100 : 0);
            $isUp = $growth >= 0;

            $stats[] = [
                'label' => $config['label'],
                'total' => number_format($total),
                'diff' => number_format(abs($diff)),
                'growth' => abs($growth),
                'is_up' => $isUp,
                'color' => $config['color'],
                'icon' => $config['icon'],
            ];
        }

        $avgScore = round((float) Attempt::whereNotNull('finished_at')->avg('score_total'), 1);
        $lastMonthAvg = round((float) Attempt::whereNotNull('finished_at')
            ->whereBetween('finished_at', [$lastMonth->startOfMonth(), $lastMonth->endOfMonth()])
            ->avg('score_total'), 1);
        $scoreDiff = round($avgScore - $lastMonthAvg, 1);
        $scoreGrowth = $lastMonthAvg > 0 ? round(($scoreDiff / $lastMonthAvg) * 100, 1) : ($avgScore > 0 ? 100 : 0);

        $stats[] = [
            'label' => __('Average Score'),
            'total' => number_format($avgScore, 1),
            'diff' => number_format(abs($scoreDiff), 1),
            'growth' => abs($scoreGrowth),
            'is_up' => $scoreGrowth >= 0,
            'color' => 'green',
            'icon' => 'award',
        ];

        return $stats;
    }

    private function getChartData(): array
    {
        $year = Carbon::now()->year;
        
        // Menggunakan SQL Aggregation agar tidak menarik jutaan object User ke RAM (Extreme Performance)
        $monthExpr = DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%m', finished_at) AS INTEGER)"
            : 'EXTRACT(MONTH FROM finished_at)';

        $monthlyCounts = Attempt::whereNotNull('finished_at')
            ->whereYear('finished_at', $year)
            ->selectRaw("{$monthExpr} as month, COUNT(*) as count")
            ->groupByRaw($monthExpr)
            ->pluck('count', 'month')
            ->toArray();
        
        $months = [];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = Carbon::create()->month($i)->format('M');
            // Jika ada datanya ambil, jika tidak 0
            $data[] = $monthlyCounts[$i] ?? 0;
        }

        return [
            'labels' => $months,
            'data' => $data,
            'total' => number_format(array_sum($data)),
            'max' => max(count($data) > 0 && max($data) > 0 ? max($data) : 10, 10), // For chart scaling
        ];
    }
}
