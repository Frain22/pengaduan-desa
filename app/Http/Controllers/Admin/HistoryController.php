<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['sometimes', 'integer', 'between:1,12'],
            'year' => ['sometimes', 'integer', 'between:2000,2100'],
            'status' => ['sometimes', 'in:pending,diproses,selesai,ditolak'],
        ]);

        $month = (int) ($filters['month'] ?? now()->month);
        $year = (int) ($filters['year'] ?? now()->year);
        $period = Carbon::createFromDate($year, $month, 1);
        $start = $period->copy()->startOfMonth();
        $end = $period->copy()->endOfMonth();

        $monthComplaints = Complaint::whereBetween('created_at', [$start, $end]);
        $statusCounts = (clone $monthComplaints)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => $statusCounts->sum(),
            'pending' => $statusCounts->get('pending', 0),
            'diproses' => $statusCounts->get('diproses', 0),
            'selesai' => $statusCounts->get('selesai', 0),
        ];

        $monthlyCounts = collect(range(1, 12))->mapWithKeys(fn (int $chartMonth) => [
            $chartMonth => Complaint::whereBetween('created_at', [
                $period->copy()->month($chartMonth)->startOfMonth(),
                $period->copy()->month($chartMonth)->endOfMonth(),
            ])->count(),
        ]);

        $maxMonthlyCount = max(1, $monthlyCounts->max());
        $chartMonths = collect(range(1, 12))->map(fn (int $chartMonth) => [
            'label' => $period->copy()->month($chartMonth)->translatedFormat('M'),
            'count' => $monthlyCounts->get($chartMonth),
            'height' => $monthlyCounts->get($chartMonth) > 0
                ? max(5, (int) round($monthlyCounts->get($chartMonth) / $maxMonthlyCount * 100))
                : 0,
        ]);

        $complaints = Complaint::with(['user', 'category'])
            ->whereBetween('created_at', [$start, $end])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $previousPeriod = $period->copy()->subMonth();
        $nextPeriod = $period->copy()->addMonth();

        return view('admin.history.index', compact(
            'month',
            'year',
            'period',
            'stats',
            'chartMonths',
            'complaints',
            'previousPeriod',
            'nextPeriod',
        ));
    }
}
