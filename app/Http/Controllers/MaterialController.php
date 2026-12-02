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

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        return view($this->indexView(), $this->indexViewData($request));
    }

    private function indexView(): string
    {
        return auth()->user()->role === 'pembina' ? 'materials.pembina' : 'materials.index';
    }

    /** @return array<string, mixed> */
    private function indexViewData(Request $request): array
    {
        $categories = Category::orderBy('name')->get();
        $query = Material::with(['category', 'creator']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $materials = $query->latest()->paginate(15);

        return compact('materials', 'categories');
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('materials.create', compact('categories'));
    }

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

    public function show(Material $material): View
    {
        $material->load(['category', 'quizzes']);

        if (auth()->user()->role === 'siswa') {
            MaterialProgress::updateOrCreate(
                ['user_id' => auth()->id(), 'material_id' => $material->id],
                ['status' => 'selesai', 'completed_at' => now()]
            );
        }

        return view('materials.show', compact('material'));
    }

    public function edit(Material $material): View
    {
        $categories = Category::orderBy('name')->get();

        return view('materials.edit', compact('material', 'categories'));
    }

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

    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Materi berhasil dihapus.');
    }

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
