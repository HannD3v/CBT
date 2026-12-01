<x-app-layout :title="'Detail Hasil Siswa'" :activeMenu="'progress'">
    <div class="flex flex-col gap-5">
        {{-- Page Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold leading-8 text-neutral-800">Detail Hasil Siswa</h1>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-gray-500">
                        Read-only
                    </span>
                </div>
                <p class="text-sm leading-5 text-gray-500">Ringkasan read-only perkembangan belajar individual.</p>
            </div>
            <a href="{{ route('progress.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-neutral-800 transition hover:bg-slate-50">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali ke Rekap</span>
            </a>
        </div>

        {{-- Student Profile Card --}}
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
            <div class="flex flex-col gap-1">
                <h2 class="text-base font-bold text-neutral-800">{{ $student->name }}</h2>
                <p class="text-[11px] text-gray-500">{{ $student->username }} · {{ $student->class?->name ?? 'Belum ada kelas' }}</p>
            </div>
            <div class="flex flex-col items-start gap-1.5 sm:items-end">
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                    PROGRESS KESELURUHAN
                </span>
                <div class="flex items-center gap-2.5">
                    <div class="h-2 w-48 overflow-hidden rounded-full bg-slate-200">
                        <div class="h-full rounded-full bg-blue-500 transition-all duration-300" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                    <span class="text-xs font-bold text-[#3861d9]">{{ $progressPercentage }}%</span>
                </div>
            </div>
        </div>

        {{-- Progress Sections (3 Cards Grid) --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 items-start">
            {{-- Card 1: Progress Materi --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-neutral-800">Progress Materi</h3>
                    <span class="rounded-full bg-[#e0ebff] px-2.5 py-1 text-[11px] font-semibold text-[#3861d9]">
                        {{ $completedCount }}/{{ $totalMaterials }} selesai
                    </span>
                </div>

                <div class="flex flex-col gap-3 pt-1">
                    @forelse($materials as $material)
                        @php
                            $isCompleted = $materialProgress->contains('material_id', $material->id);
                        @endphp
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-neutral-800 truncate pr-2" title="{{ $material->title }}">
                                    {{ $material->title }}
                                </span>
                                <span class="text-[10px] text-gray-500 shrink-0">
                                    {{ $isCompleted ? 'Selesai' : 'Belum' }}
                                </span>
                            </div>
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200">
                                <div class="h-full rounded-full {{ $isCompleted ? 'bg-blue-500 w-full' : 'bg-transparent w-0' }}"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-xs text-gray-400">Belum ada materi pembelajaran.</p>
                    @endforelse
                </div>
            </div>

            {{-- Card 2: Quiz Attempts --}}
            @php
                $avgQuizScore = $quizAttempts->avg('score');
            @endphp
            <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-neutral-800">Quiz Attempts</h3>
                    <span class="rounded-full bg-[#ede5ff] px-2.5 py-1 text-[11px] font-semibold text-[#7c3aed]">
                        Rata-rata {{ $avgQuizScore !== null ? round($avgQuizScore) : '—' }}
                    </span>
                </div>

                <div class="flex flex-col gap-2 pt-1">
                    @forelse($quizAttempts as $attempt)
                        <div class="flex items-center justify-between rounded-[10px] bg-[#f9fafd] p-2.5">
                            <div class="flex flex-col gap-0.5 min-w-0 pr-2">
                                <span class="truncate text-[11px] font-semibold text-neutral-800" title="{{ $attempt->quiz->title ?? 'Quiz' }}">
                                    {{ $attempt->quiz->title ?? 'Quiz' }}
                                </span>
                                <span class="text-[9.5px] text-gray-500">
                                    {{ $attempt->submitted_at?->format('d M Y') ?? '—' }}
                                </span>
                            </div>
                            <span class="text-[17px] font-extrabold text-[#7c3aed] shrink-0">
                                {{ $attempt->score ?? '—' }}
                            </span>
                        </div>
                    @empty
                        <p class="py-4 text-center text-xs text-gray-400">Belum ada riwayat pengerjaan quiz.</p>
                    @endforelse
                </div>
            </div>

            {{-- Card 3: Formative Writing --}}
            @php
                $scoredSubs = $submissions->whereNotNull('teacher_score');
                $avgWriting = $scoredSubs->count() > 0 ? round($scoredSubs->avg('teacher_score')) : null;
            @endphp
            <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-neutral-800">Formative Writing</h3>
                    <span class="rounded-full bg-[#def5e3] px-2.5 py-1 text-[11px] font-semibold text-[#21803d]">
                        Rata-rata {{ $avgWriting !== null ? $avgWriting : '—' }}
                    </span>
                </div>

                <div class="flex flex-col gap-2 pt-1">
                    @forelse($submissions as $submission)
                        <div class="flex items-center justify-between rounded-[10px] bg-[#f9fafd] p-2.5">
                            <div class="flex flex-col gap-0.5 min-w-0 pr-2">
                                <span class="truncate text-[11px] font-semibold text-neutral-800" title="{{ $submission->challenge->title ?? 'Tugas Writing' }}">
                                    {{ $submission->challenge->title ?? 'Tugas Writing' }}
                                </span>
                                <span class="text-[9.5px] text-gray-500">
                                    {{ in_array($submission->status, ['selesai', 'reviewed']) ? 'Selesai dinilai' : ($submission->status === 'menunggu' || $submission->status === 'submitted' ? 'Menunggu penilaian' : 'Draft') }}
                                </span>
                            </div>
                            <span class="text-[17px] font-extrabold {{ $submission->teacher_score !== null ? 'text-[#21803d]' : 'text-gray-400' }} shrink-0">
                                {{ $submission->teacher_score !== null ? round($submission->teacher_score) : '—' }}
                            </span>
                        </div>
                    @empty
                        <p class="py-4 text-center text-xs text-gray-400">Belum ada submission formative writing.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
