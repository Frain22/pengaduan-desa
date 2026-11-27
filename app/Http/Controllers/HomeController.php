<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Complaint::count(),
            'diproses' => Complaint::where('status', 'diproses')->count(),
            'selesai' => Complaint::where('status', 'selesai')->count(),
        ];

        Category::ensureDefaults();

        $categories = Category::all();
        $latest = Complaint::with('category')->latest()->take(6)->get();

        return view('home', compact('stats', 'categories', 'latest'));
    }

    // Lacak pengaduan memakai nomor tiket (publik, tanpa login)
    public function track(Request $request): View
    {
        $complaint = null;
        $searched = false;

        if ($request->filled('ticket')) {
            $searched = true;
            $complaint = Complaint::with(['category', 'responses.user'])
                ->where('ticket', strtoupper(trim($request->ticket)))
                ->first();
        }

        return view('track', compact('complaint', 'searched'));
    }
}
