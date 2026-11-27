<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Complaint::count(),
            'pending' => Complaint::where('status', 'pending')->count(),
            'diproses' => Complaint::where('status', 'diproses')->count(),
            'selesai' => Complaint::where('status', 'selesai')->count(),
            'warga' => User::where('role', 'warga')->count(),
        ];

        // Data grafik: jumlah pengaduan per kategori
        $perCategory = Category::withCount('complaints')->get();
        $chartCategory = [
            'labels' => $perCategory->pluck('name'),
            'data' => $perCategory->pluck('complaints_count'),
        ];

        // Data grafik: pengaduan 7 hari terakhir
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $chartDaily = [
            'labels' => $days->map(fn ($d) => $d->translatedFormat('d M')),
            'data' => $days->map(fn ($d) => Complaint::whereDate('created_at', $d)->count()),
        ];

        $latest = Complaint::with(['user', 'category'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'chartCategory', 'chartDaily', 'latest'));
    }
}
