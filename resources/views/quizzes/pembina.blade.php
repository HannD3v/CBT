<x-app-layout :title="'Quiz'" :activeMenu="'quizzes'">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Quiz</h1>
                <p class="text-sm leading-5 text-gray-500">Kelola Quiz pilihan ganda dan lihat rekap hasil siswa.</p>
            </div>
            <a href="{{ route('quizzes.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                </svg>
                Buat Quiz
            </a>
        </div>

        {{-- Filter tipe quiz (Semua / Quiz / Diagnostic) via GET --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('quizzes.index') }}" class="w-44">
                <div class="relative">
                    <select name="type" onchange="this.form.submit()" class="h-10 w-full appearance-none rounded-xl bg-white px-3 pr-9 text-xs font-medium text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua tipe</option>
                        {{-- @selected otomatis menandai option aktif sesuai parameter GET ?type= --}}
                        <option value="quiz" @selected(request('type') === 'quiz')>Quiz</option>
                        <option value="diagnostic" @selected(request('type') === 'diagnostic')>Diagnostic</option>
                    </select>
                    <div class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"></path>
                        </svg>
                    </div>
                </div>
            </form>
            <span class="rounded-[999px] bg-neutral-200 px-2.5 py-[5px] text-xs font-semibold text-neutral-700">{{ $quizzes->total() }} Quiz</span>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-slate-200 bg-slate-50">
                        <tr>
                            <th class="w-56 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Judul</th>
                            <th class="w-28 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Tipe</th>
                            <th class="w-52 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Materi Terkait</th>
                            <th class="w-24 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Jumlah Soal</th>
                            <th class="flex-1 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @forelse: ulangi setiap item quiz; jika kosong tampilkan blok @empty --}}
                        @forelse($quizzes as $quiz)
                            <tr class="min-h-14 border-b border-slate-200 last:border-0">
                                <td class="px-4 py-2.5 text-xs font-semibold text-neutral-800">{{ $quiz->title }}</td>
                                <td class="px-4 py-2.5">
                                    <span class="inline-flex rounded-[999px] px-2.5 py-[5px] text-xs font-semibold {{ $quiz->type === 'diagnostic' ? 'bg-violet-100 text-violet-600' : 'bg-indigo-100 text-blue-600' }}">{{ $quiz->type === 'diagnostic' ? 'Diagnostic' : 'Quiz' }}</span>
                                </td>
                                {{-- Operator ?-> (nullsafe) mencegah error jika quiz tidak terikat materi --}}
                                <td class="px-4 py-2.5 text-xs font-normal leading-4 text-neutral-800">{{ $quiz->material?->title ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-xs font-normal leading-4 text-neutral-800">{{ $quiz->questions_count }}</td>
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <a href="{{ route('quizzes.edit', $quiz) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Edit</a>
                                        <a href="{{ route('quizzes.results', $quiz) }}" class="text-xs font-semibold text-gray-500 hover:text-gray-600">Rekap</a>
                                        <form method="POST" action="{{ route('quizzes.destroy', $quiz) }}" onsubmit="return confirm('Yakin hapus quiz ini?')">
                                            {{-- @csrf token keamanan form; @method('DELETE') spoofing method DELETE dari POST --}}
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada quiz.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($quizzes->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $quizzes->withQueryString()->links('pagination.tailwind-custom') }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
