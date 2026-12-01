<x-app-layout title="Formative Assessment" activeMenu="formative">
    <div class="flex flex-col gap-5">
        {{-- Page Heading --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Formative Assessment</h1>
                <p class="text-sm leading-5 text-gray-500">Latih kemampuan writing melalui challenge yang relevan.</p>
            </div>
        </div>

        {{-- Summary Metrics (3 Cards) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e0ebff] text-blue-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-lg font-bold text-neutral-800">{{ $stats['total'] }}</p>
                    <p class="text-xs text-gray-500">Total challenge</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#ede5ff] text-[#7c3aed]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-lg font-bold text-neutral-800">{{ $stats['processing'] }}</p>
                    <p class="text-xs text-gray-500">Sedang diproses</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#def5e3] text-[#21803d]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-lg font-bold text-neutral-800">{{ $stats['graded'] }}</p>
                    <p class="text-xs text-gray-500">Sudah dinilai</p>
                </div>
            </div>
        </div>

        {{-- Challenge List --}}
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-neutral-800">Challenge Kamu</h2>
                <span class="rounded-full bg-[#ffebdb] px-3 py-1 text-xs font-semibold text-[#c2410c]">
                    Writing
                </span>
            </div>

            <div class="flex flex-col gap-3">
                @forelse($challenges as $challenge)
                    @php
                        $submission = $challenge->submissions->first();
                        $isGraded = $submission && ($submission->status === 'selesai' || $submission->teacher_score !== null);
                        $isPending = $submission && !$isGraded;
                        $targetUrl = $submission ? route('formative.submissions.show', $submission) : route('formative.challenges.show', $challenge);
                    @endphp
                    <a href="{{ $targetUrl }}" class="flex flex-wrap items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] transition-all hover:border-blue-300 hover:shadow-md">
                        {{-- Challenge Icon (Writing) --}}
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#ffebdb] text-[#c2410c]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                            </svg>
                        </div>

                        {{-- Challenge Details --}}
                        <div class="flex min-w-0 flex-1 flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <h3 class="truncate text-sm font-semibold text-neutral-800">{{ $challenge->title }}</h3>
                                <span class="rounded-full bg-[#ffebdb] px-2.5 py-0.5 text-[11px] font-semibold text-[#c2410c]">
                                    Writing
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 line-clamp-1">{{ $challenge->instruction }}</p>
                        </div>

                        {{-- Status & Meta --}}
                        <div class="flex flex-col items-end gap-1">
                            @if($isGraded)
                                <span class="rounded-full bg-[#def5e3] px-2.5 py-1 text-[11px] font-semibold text-[#21803d]">
                                    Sudah Dinilai · Skor {{ round($submission->teacher_score) }}
                                </span>
                                <span class="text-[10px] text-gray-400">
                                    Dikirim {{ $submission->created_at->format('d M Y') }}
                                </span>
                            @elseif($isPending)
                                <span class="rounded-full bg-[#ede5ff] px-2.5 py-1 text-[11px] font-semibold text-[#7c3aed]">
                                    Menunggu Penilaian
                                </span>
                                <span class="text-[10px] text-gray-400">
                                    Dikirim {{ $submission->created_at->format('d M Y') }}
                                </span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-gray-500">
                                    Belum Dikerjakan
                                </span>
                                <span class="text-[10px] text-gray-400">
                                    Buka kapan saja
                                </span>
                            @endif
                        </div>

                        <svg class="h-4 w-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-gray-500">
                        Belum ada challenge formative writing di database.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
