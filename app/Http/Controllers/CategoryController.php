<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Mengambil daftar kategori beserta jumlah materinya
        $categories = Category::withCount('materials')->orderBy('id')->paginate(15);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        // Mengarahkan ke halaman utama kategori karena form tambah ada di halaman index
        return redirect()->route('categories.index');
    }

    public function store(Request $request)
    {
        // Validasi nama kategori (wajib diisi dan belum dipakai kategori lain)
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        // Simpan kategori baru ke database
        $category = Category::create($validated);

        // Jika dibuat lewat modal di halaman materi, kembali ke form materi dengan kategori terpilih
        $redirectTo = $request->input('redirect_to');
        if ($redirectTo && str_starts_with($redirectTo, url('/materials'))) {
            $separator = str_contains($redirectTo, '?') ? '&' : '?';

            return redirect()->to($redirectTo.$separator.'category_id='.$category->id)
                ->with('success', 'Kategori berhasil ditambahkan.');
        }

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        // Mengambil daftar kategori untuk ditampilkan bersama form edit kategori terpilih
        $categories = Category::withCount('materials')->orderBy('id')->paginate(15);
        $editingCategory = $category;

        return view('categories.index', compact('categories', 'editingCategory'));
    }

    public function update(Request $request, Category $category)
    {
        // Validasi nama kategori, abaikan ID kategori yang sedang diedit agar tidak dianggap duplikat
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,'.$category->id,
        ]);

        // Perbarui data kategori di database
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // Cegah penghapusan jika kategori masih dipakai oleh materi
        if ($category->materials()->exists()) {
            return back()->withErrors(['error' => 'Kategori masih memiliki materi dan tidak dapat dihapus.']);
        }

        // Hapus kategori dari database
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
