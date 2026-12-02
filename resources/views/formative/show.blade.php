<x-app-layout :title="'Hasil Formative - ' . $submission->challenge->title" activeMenu="formative">
    @php
        $score = $submission->teacher_score;
        $isGraded = $score !== null || $submission->status === 'selesai';
    @endphp
    <div class="flex flex-col gap-5">
        {{-- Success Notification --}}
        @if(session('success'))
            <div class="flex items-center gap-2.5 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-xs font-medium text-green-800">
                <svg class="h-4 w-4 text-green-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Page Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold leading-8 text-neutral-800">Hasil Formative</h1>
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $isGraded ? 'bg-[#def5e3] text-[#21803d]' : 'bg-[#ede5ff] text-[#7c3aed]' }}">
                        {{ $isGraded ? 'Sudah Dinilai' : 'Menunggu Penilaian' }}
                    </span>
                </div>
                <p class="text-sm leading-5 text-gray-500">
                    {{ $submission->challenge->title }} · Dikirim {{ $submission->created_at->format('d F Y, H:i') }}
                    @if(auth()->user()->role === 'pembina')
                        oleh <strong class="text-neutral-800">{{ $submission->user?->name }} ({{ $submission->user?->class?->name ?? 'Siswa' }})</strong>
                    @endif
                </p>
            </div>
            <a href="{{ route('formative.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-neutral-800 transition hover:bg-slate-50">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 items-start">
            {{-- Left Column: AI Feedback & Student's Answer --}}
            <div class="lg:col-span-7 flex flex-col gap-4">
                {{-- AI Feedback Card --}}
                <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-100 text-[#7c3aed]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h2 class="text-sm font-bold text-neutral-800">AI Feedback</h2>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($submission->ai_assistance_score !== null)
                                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-600">
                                    Skor AI: {{ round((float) $submission->ai_assistance_score) }}/100
                                </span>
                            @endif
                            <span class="rounded-full bg-violet-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#7c3aed]">
                                {{ $submission->ai_feedback ? 'Tersedia' : 'Belum Dianalisis' }}
                            </span>
                            <form method="POST" action="{{ route('formative.submissions.ai-feedback', $submission) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-violet-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-[#7c3aed] transition hover:bg-violet-50">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    <span>{{ $submission->ai_feedback ? 'Analisis Ulang' : 'Generate AI Feedback' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="rounded-xl bg-[#ede5ff]/50 p-3.5 border border-violet-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#7c3aed]">Analisis AI</span>
                        <p class="mt-1 text-xs leading-5 text-neutral-800 whitespace-pre-line">
                            {{ $submission->ai_feedback ?: 'Belum ada analisis AI. Klik "Generate AI Feedback" untuk menganalisis tulisan.' }}
                        </p>
                    </div>
                </div>

                {{-- Student Writing Answer Card --}}
                <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-neutral-800">Jawaban Writing</h2>
                        <span class="rounded-full bg-[#ffebdb] px-2.5 py-0.5 text-[11px] font-semibold text-[#c2410c]">
                            Writing
                        </span>
                    </div>
                    <div class="rounded-xl bg-[#f9fafd] p-4 border border-slate-200">
                        <p class="text-xs font-normal leading-6 text-neutral-800 whitespace-pre-line">
                            {{ $submission->content_text }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Teacher's Assessment --}}
            <div class="lg:col-span-5 flex flex-col gap-4">
                <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <h2 class="text-base font-bold text-neutral-800">Penilaian Pembina</h2>
                            <p class="text-[11px] text-gray-500">
                                {{ $submission->reviewer?->name ? 'Dinilai oleh ' . $submission->reviewer->name : 'Belum dinilai' }}
                            </p>
                        </div>
                    </div>

                    @if(auth()->user()->role === 'pembina')
                        {{-- Form Penilaian oleh Pembina --}}
                        <form method="POST" action="{{ route('formative.submissions.grade', $submission) }}" class="flex flex-col gap-4 border-t border-slate-100 pt-3">
                            @csrf
                            <div class="flex flex-col gap-1.5">
                                <label for="teacher_score" class="text-xs font-semibold text-neutral-800">Nilai Akhir (0 - 100)</label>
                                <input
                                    id="teacher_score"
                                    type="number"
                                    name="teacher_score"
                                    min="0"
                                    max="100"
                                    value="{{ old('teacher_score', $submission->teacher_score) }}"
                                    required
                                    placeholder="Contoh: 88"
                                    class="h-11 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-xs text-neutral-800 outline-none transition focus:ring-2 focus:ring-blue-500"
                                >
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="teacher_comment" class="text-xs font-semibold text-neutral-800">Komentar & Masukan Pembina</label>
                                <textarea
                                    id="teacher_comment"
                                    name="teacher_comment"
                                    rows="4"
                                    placeholder="Berikan umpan balik atau saran perbaikan untuk tulisan siswa..."
                                    class="w-full rounded-xl border border-slate-200 bg-white p-3 text-xs text-neutral-800 outline-none transition focus:ring-2 focus:ring-blue-500 placeholder:text-gray-400"
                                >{{ old('teacher_comment', $submission->teacher_comment) }}</textarea>
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-5 h-10 text-xs font-bold text-white transition hover:bg-blue-600 focus:ring-2 focus:ring-blue-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Simpan Penilaian</span>
                            </button>
                        </form>
                    @else
                        {{-- Tampilan Read-only untuk Siswa --}}
                        <div class="flex items-center justify-between py-2">
                            <span class="text-xs font-medium text-gray-500">Nilai akhir</span>
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl {{ $score !== null ? 'bg-[#def5e3] text-[#21803d]' : 'bg-slate-100 text-gray-400' }} text-xl font-extrabold">
                                {{ $score !== null ? round($score) : '—' }}
                            </div>
                        </div>

                        @if($score !== null)
                            <div class="rounded-xl bg-[#def5e3]/60 p-3.5 border border-green-200">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#21803d]">Komentar Pembina</span>
                                <p class="mt-1.5 text-xs leading-5 text-neutral-800">
                                    {{ $submission->teacher_comment ?: 'Tulisan telah ditinjau dan dinilai.' }}
                                </p>
                            </div>
                        @else
                            <div class="rounded-xl bg-amber-50 p-3.5 border border-amber-200 text-xs text-amber-700">
                                Submission kamu sedang dalam antrean review oleh Pembina.
                            </div>
                        @endif

                        <div class="rounded-xl bg-slate-50 p-3 text-center text-[11px] text-gray-400 border border-slate-100">
                            Hasil, feedback AI, nilai, dan komentar bersifat read-only.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
