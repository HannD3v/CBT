<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Support\RichTextSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

// Controller manajemen materi belajar (list/filter untuk semua, CRUD untuk pembina)
class MaterialController extends Controller
{
    // Tampilkan daftar materi sesuai role user (pembina atau siswa)
    public function index(Request $request): View
    {
        return view($this->indexView(), $this->indexViewData($request));
    }

    // Tentukan view daftar materi berdasarkan role login (=== cek nilai sekaligus tipe string)
    private function indexView(): string
    {
        return auth()->user()->role === 'pembina' ? 'materials.pembina' : 'materials.index';
    }

    /** @return array<string, mixed> */
    // Ambil daftar materi dengan filter kategori dan urutan terbaru
    private function indexViewData(Request $request): array
    {
        $categories = Category::orderBy('name')->get();
        // with() melakukan eager loading relasi agar tidak terjadi query berulang (N+1)
        $query = Material::with(['category', 'creator']);

        // filled() mengecek parameter category_id ada dan tidak kosong
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        // latest() mengurutkan dari data terbaru; paginate(15) membagi 15 baris per halaman
        $materials = $query->latest()->paginate(15);

        // compact() membungkus variabel $materials & $categories menjadi array untuk dikirim ke view
        return compact('materials', 'categories');
    }

    // Tampilkan form tambah materi baru
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('materials.create', compact('categories'));
    }

    // Validasi, sanitasi HTML konten, lalu simpan materi baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $validated['content'] = $this->sanitizeContent($validated['content']);
        $validated['created_by'] = auth()->id();

        Material::create($validated);

        return redirect()->route('materials.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    // Tampilkan detail materi; jika siswa yang membuka, catat progress selesai
    public function show(Material $material): View
    {
        $material->load(['category', 'quizzes']);

        if (auth()->user()->role === 'siswa') {
            // updateOrCreate() perbarui jika progress sudah ada, atau buat baru jika belum ada
            MaterialProgress::updateOrCreate(
                ['user_id' => auth()->id(), 'material_id' => $material->id],
                ['status' => 'selesai', 'completed_at' => now()]
            );
        }

        return view('materials.show', compact('material'));
    }

    // Tampilkan form edit materi
    public function edit(Material $material): View
    {
        $categories = Category::orderBy('name')->get();

        return view('materials.edit', compact('material', 'categories'));
    }

    // Validasi, sanitasi HTML, dan perbarui data materi
    public function update(Request $request, Material $material): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $validated['content'] = $this->sanitizeContent($validated['content']);

        $material->update($validated);

        return redirect()->route('materials.index')->with('success', 'Materi berhasil diubah.');
    }

    // Hapus materi dari database
    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Materi berhasil dihapus.');
    }

    // Bersihkan HTML hasil rich-text editor dari tag/atribut berbahaya dan tolak jika kosong
    private function sanitizeContent(string $content): string
    {
        $sanitized = RichTextSanitizer::sanitize($content);
        if (trim(strip_tags($sanitized)) === '') {
            throw ValidationException::withMessages([
                'content' => 'Konten materi wajib diisi.',
            ]);
        }

        return $sanitized;
    }
}
