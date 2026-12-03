<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Controller manajemen kelas oleh pembina (daftar, tambah, edit, hapus)
class ClassController extends Controller
{
    // Tampilkan daftar kelas beserta jumlah siswa
    public function index(): View
    {
        return view('classes.index', $this->indexViewData());
    }

    // Ambil data kelas terurut berdasarkan ID dengan jumlah siswa
    private function indexViewData(): array
    {
        $classes = SchoolClass::withCount('students')->orderBy('id')->paginate(15);

        return compact('classes');
    }

    // Arahkan rute create ke halaman utama kelas (form ada di index)
    public function create(): RedirectResponse
    {
        return redirect()->route('classes.index');
    }

    // Simpan kelas baru dengan validasi nama unik
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('classes', 'name')],
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    // Tampilkan halaman kelas dengan mode edit untuk kelas terpilih
    public function edit(SchoolClass $class): View
    {
        return view('classes.index', array_merge($this->indexViewData(), [
            'editingClass' => $class,
        ]));
    }

    // Perbarui nama kelas
    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('classes', 'name')->ignore($class->id)],
        ]);

        $class->update($validated);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    // Hapus kelas jika tidak memiliki siswa terdaftar
    public function destroy(SchoolClass $class): RedirectResponse
    {
        if ($class->students()->exists()) {
            return back()->withErrors(['error' => 'Kelas masih memiliki siswa dan tidak dapat dihapus.']);
        }

        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
