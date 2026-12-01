<x-app-layout :title="'Rekap Hasil Siswa'" :activeMenu="'progress'">
    <div class="flex flex-col gap-5">
        {{-- Page Heading --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Rekap Hasil Siswa</h1>
                <p class="text-sm leading-5 text-gray-500">Bandingkan progress materi, skor quiz, dan nilai Formative Writing setiap siswa.</p>
            </div>
        </div>

        {{-- Result Controls: Filter & Search --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('progress.index') }}" class="flex flex-wrap items-center gap-2.5">
                {{-- Filter Kelas --}}
                <div class="relative">
                    <select name="class_id" onchange="this.form.submit()" class="h-10 w-48 appearance-none rounded-xl border border-slate-200 bg-white pl-9 pr-9 text-xs font-medium text-neutral-800 outline-none transition focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    <svg class="pointer-events-none absolute right-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>

                {{-- Search --}}
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path stroke-linecap="round" d="M20 20l-3.5-3.5"></path>
                    </svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa" class="h-10 w-64 rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-xs font-normal text-neutral-800 outline-none placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="sr-only">Cari</button>
                </div>

                @if(request()->hasAny(['class_id', 'search']) && (request('class_id') || request('search')))
                    <a href="{{ route('progress.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium ml-1">
                        Reset filter
                    </a>
                @endif
            </form>
        </div>

        {{-- Data Table --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-slate-200 bg-[#f9fafd]">
                        <tr>
                            <th class="w-56 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Nama Siswa</th>
                            <th class="w-36 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Kelas</th>
                            <th class="w-44 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Progress Materi</th>
                            <th class="w-44 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Skor Quiz</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Nilai Formative Writing</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($students as $student)
                            @php
                                $matCount = $student->materialProgress->count();
                                $matPercent = $totalMaterials > 0 ? round(($matCount / $totalMaterials) * 100) : 0;
                                
                                $attemptCount = $student->quizAttempts->count();
                                $avgQuizScore = $attemptCount > 0 ? round($student->quizAttempts->avg('score')) : null;
                                
                                $reviewedSubmissions = $student->submissions->whereIn('status', ['selesai', 'reviewed']);
                                $scoredSubmissions = $student->submissions->whereNotNull('teacher_score');
                                $avgWritingScore = $scoredSubmissions->count() > 0 ? round($scoredSubmissions->avg('teacher_score')) : null;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3">
                                    <a href="{{ route('progress.student', $student) }}" class="text-xs font-semibold text-neutral-800 hover:text-blue-600 transition-colors">
                                        {{ $student->name }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">
                                    {{ $student->class?->name ?? 'Belum ada kelas' }}
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="inline-flex w-36 flex-col gap-0.5 rounded-[10px] bg-[#e0ebff] p-2.5">
                                        <span class="text-sm font-extrabold text-[#3861d9]">
                                            {{ $matCount }}/{{ $totalMaterials }}
                                        </span>
                                        <span class="text-[10px] text-gray-500">
                                            {{ $matPercent }}%
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="inline-flex w-36 flex-col gap-0.5 rounded-[10px] bg-[#ede5ff] p-2.5">
                                        <span class="text-sm font-extrabold text-[#7c3aed]">
                                            {{ $avgQuizScore !== null ? $avgQuizScore : '—' }}
                                        </span>
                                        <span class="text-[10px] text-gray-500">
                                            {{ $attemptCount }} attempt
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="inline-flex w-36 flex-col gap-0.5 rounded-[10px] bg-[#def5e3] p-2.5">
                                        <span class="text-sm font-extrabold text-[#21803d]">
                                            {{ $avgWritingScore !== null ? $avgWritingScore : '—' }}
                                        </span>
                                        <span class="text-[10px] text-gray-500">
                                            {{ $reviewedSubmissions->count() }} dinilai
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                                    Tidak ada data siswa yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $students->links('pagination.tailwind-custom') }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
