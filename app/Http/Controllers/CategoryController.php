<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', $this->indexViewData());
    }

    private function indexViewData(): array
    {
        $categories = Category::withCount('materials')->orderBy('id')->paginate(15);

        return compact('categories');
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('categories.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')],
        ]);

        $category = Category::create($validated);
        $redirectTo = $request->string('redirect_to')->toString();

        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/materials'))) {
            $separator = str_contains($redirectTo, '?') ? '&' : '?';

            return redirect()->to($redirectTo.$separator.'category_id='.$category->id)
                ->with('success', 'Kategori berhasil ditambahkan.');
        }

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('categories.index', array_merge($this->indexViewData(), [
            'editingCategory' => $category,
        ]));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->materials()->exists()) {
            return back()->withErrors(['error' => 'Kategori masih memiliki materi dan tidak dapat dihapus.']);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
