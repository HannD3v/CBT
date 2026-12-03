<x-app-layout :title="'Rekap Quiz'" :activeMenu="'quizzes'">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Rekap Quiz</h1>
                <p class="text-sm leading-5 text-gray-500">{{ $quiz->title }}</p>
            </div>
            <a href="{{ route('quizzes.index') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 transition hover:bg-slate-50">Kembali</a>
        </div>

        {{-- Kartu ringkasan statistik rekap quiz --}}
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
                <p class="text-xs font-medium text-gray-500">Total Percobaan</p>
                <p class="mt-1.5 text-2xl font-bold text-neutral-800">{{ $attempts->count() }}</p>
            </div>
            <div class="rounded-2xl bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
                <p class="text-xs font-medium text-gray-500">Rata-rata Skor</p>
                <p class="mt-1.5 text-2xl font-bold text-neutral-800">{{ $attempts->avg('score') ? round($attempts->avg('score')).'%' : '—' }}</p>
            </div>
            <div class="rounded-2xl bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
                <p class="text-xs font-medium text-gray-500">Jumlah Soal</p>
                <p class="mt-1.5 text-2xl font-bold text-neutral-800">{{ $quiz->questions()->count() }}</p>
            </div>
        </div>

        {{-- Tabel daftar nilai siswa yang telah mengerjakan quiz --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-slate-200 bg-slate-50">
                        <tr>
                            <th class="flex-1 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Siswa</th>
                            <th class="w-28 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Skor</th>
                            <th class="w-44 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Waktu</th>
                            <th class="w-24 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attempts as $attempt)
                            <tr class="min-h-14 border-b border-slate-200 last:border-0">
                                <td class="px-4 py-2.5 text-xs font-semibold text-neutral-800">{{ $attempt->user?->name ?? 'Siswa dihapus' }}</td>
                                <td class="px-4 py-2.5 text-xs font-normal text-neutral-800">{{ $attempt->score !== null ? $attempt->score.'%' : 'Belum selesai' }}</td>
                                <td class="px-4 py-2.5 text-xs font-normal text-neutral-800">{{ $attempt->submitted_at?->format('d M Y H:i') ?? '—' }}</td>
                                <td class="px-4 py-2.5">
                                    <a href="{{ route('quiz-attempts.result', $attempt) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada siswa yang mengerjakan quiz ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
