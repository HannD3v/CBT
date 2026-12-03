<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

// Controller untuk pembina kelola akun siswa (CRUD siswa, reset password)
// Alur: pembina akses menu siswa -> tambah/hapus/reset password siswa -> sistem generate kredensial default
class StudentController extends Controller
{
    // Method index: tampilkan daftar semua siswa dengan pagination
    // Alur: ambil semua user dengan role siswa -> load relasi kelas -> tampilkan dalam tabel
    // Return: view daftar siswa dengan data siswa dan kelas
    public function index(Request $request): View
    {
        return view('students.index', $this->indexViewData($request));
    }

    // Query daftar siswa dengan filter kelas, pencarian nama/username, urut terbaru, dan pagination
    private function indexViewData(Request $request): array
    {
        $validated = $request->validate([
            'class_id' => 'nullable|exists:classes,id',
            'search' => 'nullable|string|max:100',
        ]);

        $classId = $validated['class_id'] ?? null;
        $search = trim($validated['search'] ?? '');

        $students = User::where('role', 'siswa')
            ->with('class')
            // when() menjalankan filter hanya jika kondisi pertama bernilai true
            ->when($classId !== null, fn ($query) => $query->where('class_id', $classId)) // Filter per kelas
            ->when($search !== '', function ($query) use ($search) {
                // Pencarian berdasarkan nama atau username siswa
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString(); // withQueryString() menjaga parameter ?class_id & ?search tetap ikut saat pindah halaman

        $classes = SchoolClass::orderBy('name')->get(); // Urutkan daftar kelas untuk dropdown filter

        return compact('students', 'classes', 'classId', 'search');
    }

    // Method create: tampilkan form tambah siswa baru
    // Return: view form tambah siswa dengan dropdown kelas
    public function create(): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('students.create', compact('classes'));
    }

    // Tampilkan form edit data siswa
    public function edit(User $student): View|RedirectResponse
    {
        if ($student->role !== 'siswa') {
            return back()->withErrors(['error' => 'User ini bukan siswa.']);
        }

        $classes = SchoolClass::orderBy('name')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    // Simpan perubahan nama, username, dan kelas siswa
    public function update(Request $request, User $student): RedirectResponse
    {
        if ($student->role !== 'siswa') {
            return back()->withErrors(['error' => 'User ini bukan siswa.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            // Rule::unique()->ignore() memastikan username unik kecuali milik siswa yang sedang diedit
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($student->id)],
            'class_id' => 'required|exists:classes,id',
        ]);

        $student->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'class_id' => $validated['class_id'],
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Method store: proses tambah siswa baru dengan kredensial default
    // Alur: validasi input -> buat akun siswa -> generate password default -> simpan ke database -> tampilkan kredensial
    // Input: name (nama siswa), username (username unik), class_id (ID kelas)
    // Return: redirect ke daftar siswa dengan notifikasi kredensial (username & password default)
    public function store(Request $request): RedirectResponse
    {
        // Validasi input: nama, username harus unik, kelas harus ada
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'class_id' => 'required|exists:classes,id',
        ]);

        // Password default otomatis: 'password123'
        $defaultPassword = 'password123';

        // Buat akun siswa baru dengan role 'siswa'
        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($defaultPassword), // Hash password untuk keamanan
            'role' => 'siswa',
            'class_id' => $validated['class_id'],
        ]);

        // Redirect dengan notifikasi kredensial untuk diberikan ke siswa
        return redirect()->route('students.index')->with('success', "Akun siswa berhasil dibuat. Username: {$user->username} | Default Password: {$defaultPassword}");
    }

    // Tampilkan modal konfirmasi reset password beserta password baru acak
    public function showResetPassword(Request $request, User $student): View|RedirectResponse
    {
        if ($student->role !== 'siswa') {
            return back()->withErrors(['error' => 'Hanya password siswa yang dapat di-reset.']);
        }

        $base = Str::lower(preg_replace('/[^a-z]/i', '', $student->name) ?: 'siswa');
        $newPassword = substr($base, 0, 8).random_int(10, 99);

        return view('students.index', array_merge($this->indexViewData($request), [
            'resetStudent' => $student,
            'newPassword' => $newPassword,
        ]));
    }

    // Simpan password baru hasil reset ke database dalam bentuk hash
    public function resetPassword(Request $request, User $student): RedirectResponse
    {
        if ($student->role !== 'siswa') {
            return back()->withErrors(['error' => 'Hanya password siswa yang dapat di-reset.']);
        }

        $validated = $request->validate([
            'password' => 'required|string|min:6|max:100',
        ]);

        $student->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('students.index')->with('success', "Password siswa {$student->name} berhasil di-reset.");
    }

    // Method destroy: hapus akun siswa
    // Alur: cek apakah user adalah siswa -> hapus dari database -> redirect dengan notifikasi
    // Params: $student (model User siswa yang akan dihapus)
    // Return: redirect ke daftar siswa dengan notifikasi sukses atau error
    public function destroy(User $student): RedirectResponse
    {
        // Validasi hanya siswa yang bisa dihapus
        if ($student->role !== 'siswa') {
            return back()->withErrors(['error' => 'User ini bukan siswa.']);
        }

        // Hapus siswa (cascade delete akan hapus data terkait: progress, quiz attempts, submissions)
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
