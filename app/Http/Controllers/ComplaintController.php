<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    // Daftar pengaduan milik warga yang login
    public function index(Request $request): View
    {
        $complaints = $request->user()->complaints()
            ->with('category')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $counts = $request->user()->complaints()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('complaints.index', compact('complaints', 'counts'));
    }

    public function create(): View
    {
        Category::ensureDefaults();

        $categories = Category::orderBy('name')->get();

        return view('complaints.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Pilih kategori pengaduan.',
            'title.required' => 'Judul pengaduan wajib diisi.',
            'location.required' => 'Lokasi kejadian wajib diisi.',
            'description.required' => 'Isi pengaduan wajib diisi.',
            'description.min' => 'Isi pengaduan minimal 20 karakter agar jelas.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('complaints', 'public');
        }

        $complaint = $request->user()->complaints()->create($data);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Pengaduan terkirim! Simpan nomor tiket: '.$complaint->ticket);
    }

    public function show(Request $request, Complaint $complaint): View
    {
        // Warga hanya boleh melihat pengaduannya sendiri
        abort_unless($complaint->user_id === $request->user()->id, 403);

        $complaint->load(['category', 'responses.user']);

        return view('complaints.show', compact('complaint'));
    }
}
