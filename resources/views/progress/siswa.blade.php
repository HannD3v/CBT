<x-app-layout title="Progress Belajar" activeMenu="progress">
    <div class="max-w-6xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-neutral-800">Progress Belajar</h1>
            <p class="mt-1 text-sm text-gray-500">Lihat perkembangan materi, skor quiz, dan hasil formative secara terpisah.</p>
        </div>

        <section class="p-4 bg-white rounded-2xl shadow-sm border border-slate-200 flex gap-4">
            <div class="w-14 h-14 shrink-0 bg-indigo-100 text-blue-500 rounded-xl flex items-center justify-center text-2xl">▣</div>
            <div class="flex-1 min-w-0 space-y-2">
                <div class="flex justify-between items-center"><div><h2 class="text-base font-bold text-neutral-800">Progress Materi</h2><p class="text-xs text-gray-500">{{ $materialStats['completed'] }} dari {{ $materialStats['total'] }} materi telah diselesaikan</p></div><strong class="text-xl text-blue-500">{{ $materialStats['percentage'] }}%</strong></div>
                <div class="h-2 bg-slate-200 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: {{ $materialStats['percentage'] }}%"></div></div>
                <div class="flex gap-2 text-xs font-semibold"><span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full">Selesai {{ $materialStats['completed'] }}</span><span class="px-2.5 py-1 bg-indigo-100 text-blue-600 rounded-full">Sedang {{ $materialStats['in_progress'] }}</span></div>
            </div>
        </section>

        <div class="grid lg:grid-cols-2 gap-3.5">
            <section class="p-4 bg-white rounded-2xl shadow-sm border border-slate-200 space-y-3">
                <div class="flex justify-between items-center"><div><h2 class="text-base font-bold text-neutral-800">Rekap Skor Quiz</h2><p class="text-[10px] text-gray-500">Skor ditampilkan per quiz</p></div><span class="px-2.5 py-1 bg-violet-100 text-violet-600 rounded-full text-xs font-semibold">{{ $quizAttempts->whereNotNull('submitted_at')->count() }} selesai</span></div>
                @forelse($quizAttempts as $attempt)
                    <a href="{{ $attempt->submitted_at ? route('quiz-attempts.result', $attempt) : route('quiz-attempts.show', $attempt) }}" class="p-3 bg-slate-50 rounded-xl flex justify-between items-center hover:bg-slate-100"><div><p class="text-xs font-semibold text-neutral-800">{{ $attempt->quiz->title }}</p><p class="text-[10px] text-gray-500">{{ $attempt->submitted_at ? 'Selesai' : 'Belum Dikerjakan' }}</p></div><div class="w-11 h-11 {{ $attempt->submitted_at ? 'bg-violet-100 text-violet-600' : 'bg-slate-100 text-gray-400' }} rounded-xl flex items-center justify-center text-base font-bold">{{ $attempt->submitted_at ? $attempt->score : '—' }}</div></a>
                @empty
                    <p class="py-6 text-center text-sm text-gray-500">Belum ada quiz dikerjakan.</p>
                @endforelse
            </section>

            <section class="p-4 bg-white rounded-2xl shadow-sm border border-slate-200 space-y-3">
                <div class="flex justify-between items-center"><div><h2 class="text-base font-bold text-neutral-800">Rekap Formative</h2><p class="text-[10px] text-gray-500">Status dan nilai per challenge</p></div><span class="px-2.5 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">{{ $submissions->count() }} challenge</span></div>
                @forelse($submissions as $submission)
                    @php($graded = $submission->status === 'selesai')
                    <a href="{{ route('formative.submissions.show', $submission) }}" class="p-3 bg-slate-50 rounded-xl flex items-center gap-2.5 hover:bg-slate-100"><div class="flex-1 min-w-0"><p class="text-xs font-semibold text-neutral-800 truncate">{{ $submission->challenge->title }}</p><p class="text-[10px] text-gray-500">Formative</p></div><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $graded ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-yellow-700' }}">{{ $graded ? 'Sudah Dinilai' : 'Menunggu Penilaian' }}</span><div class="w-10 h-10 {{ $graded ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-gray-400' }} rounded-xl flex items-center justify-center text-sm font-bold">{{ $graded ? $submission->teacher_score : '—' }}</div></a>
                @empty
                    <p class="py-6 text-center text-sm text-gray-500">Belum ada formative dikirim.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>
