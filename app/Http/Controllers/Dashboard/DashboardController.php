<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
        $now = Carbon::now();
        $lastMonth = $now->copy()->subMonth();
        $company = Company::current();
        $baseQuery = User::when($company, fn ($q) => $q->where('company_id', $company->id))
            ->when(!$company, fn ($q) => $q->whereRaw('1 = 0'));

        $statConfigs = [
            'total_users' => [
                'label' => 'Total Users',
                'color' => 'blue',
                'icon' => 'users',
                'query' => clone $baseQuery,
            ],
            'active_users' => [
                'label' => 'Active Users',
                'color' => 'green',
                'icon' => 'user-check',
                'query' => (clone $baseQuery)->where('status', 1),
            ],
            'inactive_users' => [
                'label' => 'Inactive Users',
                'color' => 'red',
                'icon' => 'user-x',
                'query' => (clone $baseQuery)->where('status', 0),
            ],
            'unverified_users' => [
                'label' => 'Unverified Emails',
                'color' => 'yellow',
                'icon' => 'mail-warning',
                'query' => (clone $baseQuery)->whereNull('email_verified_at'),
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

        return $stats;
    }

    private function getChartData(): array
    {
        $year = Carbon::now()->year;
        $company = Company::current();
        
        // Menggunakan SQL Aggregation agar tidak menarik jutaan object User ke RAM (Extreme Performance)
        $monthlyCounts = User::when($company, fn ($q) => $q->where('company_id', $company->id))
            ->when(!$company, fn ($q) => $q->whereRaw('1 = 0'))
            ->whereYear('created_at', $year)
            ->selectRaw('EXTRACT(MONTH FROM created_at) as month, COUNT(*) as count')
            ->groupByRaw('EXTRACT(MONTH FROM created_at)')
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
