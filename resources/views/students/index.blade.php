<x-app-layout :title="'Daftar Siswa'" :activeMenu="'students'">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Daftar Siswa</h1>
                <p class="text-sm leading-5 text-gray-500">Kelola akun siswa dan penempatan kelas program Joyful English.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                </svg>
                <span>+ Tambah Siswa</span>
            </a>
        </div>

        {{-- Filter kelas dan pencarian nama/username siswa via GET --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('students.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select name="class_id" onchange="this.form.submit()" class="h-10 w-48 appearance-none rounded-xl border border-slate-200 bg-white pl-9 pr-9 text-xs font-medium text-neutral-800 outline-none transition focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected((string) $classId === (string) $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    <svg class="pointer-events-none absolute right-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path stroke-linecap="round" d="M20 20l-3.5-3.5"></path>
                    </svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama atau username" class="h-10 w-64 rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-xs font-normal text-neutral-800 outline-none placeholder:text-gray-500 focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="sr-only">Cari siswa</button>
                </div>
            </form>
            <a href="{{ route('classes.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 transition hover:bg-slate-50">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                Kelola Kelas
            </a>
        </div>

        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-neutral-800">Semua Siswa</h2>
            <p class="text-xs font-normal text-gray-500">Menampilkan {{ $students->count() }} dari {{ $students->total() }} siswa</p>
        </div>

        {{-- Tabel daftar siswa beserta aksi edit, reset password, dan hapus --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-slate-200 bg-slate-50">
                        <tr>
                            <th class="w-56 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Nama</th>
                            <th class="w-48 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Username</th>
                            <th class="w-32 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Kelas</th>
                            <th class="flex-1 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr class="min-h-14 border-b border-slate-200 px-4 py-2.5 last:border-0">
                                <td class="px-4 py-2.5">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-xs font-semibold text-neutral-800">{{ $student->name }}</span>
                                        <span class="text-[10px] font-normal text-gray-500">Akun aktif</span>
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 text-xs font-normal leading-4 text-neutral-800">{{ $student->username }}</td>
                                <td class="px-4 py-2.5">
                                    <span class="rounded-[999px] bg-indigo-100 px-2.5 py-[5px] text-xs font-semibold text-blue-600">{{ $student->class->name ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <a href="{{ route('students.edit', $student) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Edit</a>
                                        <a href="{{ route('students.reset-password.confirm', $student) }}" class="text-xs font-semibold text-gray-500 hover:text-neutral-800">Reset Password</a>
                                        <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Yakin hapus siswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada siswa yang cocok dengan pencarian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($students->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $students->links('pagination.tailwind-custom') }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modal konfirmasi reset password siswa --}}
    @if(isset($resetStudent) && isset($newPassword))
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/30 p-4">
            <div class="w-full max-w-[490px] rounded-2xl bg-white p-6 shadow-[0px_16px_36px_0px_rgba(16,24,40,0.18)]">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100">
                        <svg class="h-5 w-5 text-yellow-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2v1.5a2 2 0 01-2 2h-1v4a2 2 0 01-4 0v-4H9a2 2 0 01-2-2V9a2 2 0 012-2h1V6a3 3 0 016 0v1z"></path>
                        </svg>
                    </div>
                    <div class="flex flex-1 flex-col gap-1">
                        <h2 class="text-base font-bold text-neutral-800">Reset password {{ $resetStudent->name }} ke default?</h2>
                        <p class="text-xs leading-4 text-gray-500">Password lama tidak dapat digunakan lagi setelah tindakan ini.</p>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-1.5 rounded-xl bg-green-100 p-3.5">
                    <p class="text-xs font-normal text-gray-500">Password default baru — ditampilkan satu kali</p>
                    <div class="flex items-center justify-between rounded-[10px] bg-white p-2.5">
                        <span class="text-base font-bold text-neutral-800">{{ $newPassword }}</span>
                        <button type="button" onclick="navigator.clipboard.writeText(@js($newPassword))" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Salin</button>
                    </div>
                </div>

                <div class="mt-4 flex items-start justify-end gap-2.5">
                    <a href="{{ route('students.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 transition hover:bg-slate-50">Batal</a>
                    <form method="POST" action="{{ route('students.reset-password', $resetStudent) }}">
                        @csrf
                        <input type="hidden" name="password" value="{{ $newPassword }}">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Reset Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
