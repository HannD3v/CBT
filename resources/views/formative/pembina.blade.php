<x-app-layout :title="'Formative Writing - Pembina'" activeMenu="formative">
    <div class="flex flex-col gap-5">
        {{-- Page Heading --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Formative Writing</h1>
                <p class="text-sm leading-5 text-gray-500">Kelola tugas Writing dan nilai submission siswa.</p>
            </div>
        </div>

        {{-- Writing Context Banner (Identik dengan Figma) --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#ffebdb] p-3.5 border border-orange-200/60">
            <div class="flex items-center gap-3">
                <div class="text-[#c2410c]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                    </svg>
                </div>
                <p class="text-xs font-normal text-neutral-800">
                    Seluruh formative pada modul Pembina berfokus pada kemampuan Writing.
                </p>
            </div>
            <span class="rounded-full bg-[#fff2cc] px-2.5 py-0.5 text-[11px] font-semibold text-[#9e730d]">
                Writing only
            </span>
        </div>

        {{-- Data Table: Challenge List --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-slate-200 bg-[#f9fafd]">
                        <tr>
                            <th class="w-80 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Judul</th>
                            <th class="w-48 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Jumlah Submission</th>
                            <th class="w-48 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Menunggu Dinilai</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Instruksi Singkat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($challenges as $challenge)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="text-xs font-semibold text-neutral-800">
                                        {{ $challenge->title }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-neutral-800 font-medium">
                                    {{ $challenge->submissions_count }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($challenge->pending_count > 0)
                                        <span class="inline-flex rounded-full bg-[#fff2cc] px-2.5 py-1 text-[11px] font-semibold text-[#9e730d]">
                                            {{ $challenge->pending_count }} menunggu
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#def5e3] px-2.5 py-1 text-[11px] font-semibold text-[#21803d]">
                                            Semua dinilai
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500 truncate max-w-xs">
                                    {{ $challenge->instruction }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                                    Belum ada challenge formative di database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Submissions List for Review --}}
        <div class="flex flex-col gap-3 pt-2">
            <h2 class="text-base font-bold text-neutral-800">Daftar Pengumpulan Siswa</h2>
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b border-slate-200 bg-[#f9fafd]">
                            <tr>
                                <th class="w-56 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Nama Siswa</th>
                                <th class="w-64 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Challenge</th>
                                <th class="w-36 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="w-28 px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Nilai</th>
                                <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($submissions as $submission)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-4 py-3 text-xs font-semibold text-neutral-800">
                                        {{ $submission->user?->name ?? 'Siswa' }}
                                    </td>
                                    <td class="px-4 py-3 text-xs text-neutral-800">
                                        {{ $submission->challenge?->title }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($submission->teacher_score !== null || $submission->status === 'selesai')
                                            <span class="rounded-full bg-[#def5e3] px-2.5 py-0.5 text-[11px] font-semibold text-[#21803d]">
                                                Sudah Dinilai
                                            </span>
                                        @else
                                            <span class="rounded-full bg-[#ede5ff] px-2.5 py-0.5 text-[11px] font-semibold text-[#7c3aed]">
                                                Menunggu Penilaian
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs font-bold text-neutral-800">
                                        {{ $submission->teacher_score !== null ? round($submission->teacher_score) : '—' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('formative.submissions.show', $submission) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-800">
                                            <span>{{ $submission->teacher_score !== null ? 'Lihat / Edit Nilai' : 'Beri Nilai' }}</span>
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                        Belum ada submission dari siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
