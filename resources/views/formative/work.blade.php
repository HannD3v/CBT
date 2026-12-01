<x-app-layout :title="'Kerjakan Formative - ' . $challenge->title" activeMenu="formative">
    <div class="flex flex-col gap-5">
        {{-- Page Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">{{ $challenge->title }}</h1>
                <p class="text-sm leading-5 text-gray-500">Formative challenge · Pola input Writing</p>
            </div>
            <a href="{{ route('formative.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-neutral-800 transition hover:bg-slate-50">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali ke Formative</span>
            </a>
        </div>

        {{-- Submission Workspace (2 Columns) --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 items-start">
            {{-- Left Column: Challenge Instructions --}}
            <div class="lg:col-span-4 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-neutral-800">Instruksi Challenge</h2>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-gray-500">
                        Draft
                    </span>
                </div>

                <p class="text-xs leading-6 text-neutral-800 font-normal">
                    {{ $challenge->instruction }}
                </p>

                {{-- Requirements checklist --}}
                <div class="flex flex-col gap-2.5 pt-1">
                    <div class="flex items-start gap-2.5">
                        <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e0ebff] text-blue-600 mt-0.5">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <p class="text-[11px] leading-5 text-gray-500">Gunakan 100–150 kata untuk writing.</p>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e0ebff] text-blue-600 mt-0.5">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <p class="text-[11px] leading-5 text-gray-500">Gunakan kalimat dan tenses yang sesuai.</p>
                    </div>
                </div>

                {{-- Locked Notice --}}
                <div class="flex items-start gap-3 rounded-xl bg-[#fff2cc] p-3.5 border border-amber-200/50">
                    <svg class="h-5 w-5 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-bold text-neutral-800">Submission terkunci</span>
                        <span class="text-[11px] leading-4 text-gray-600">Setelah dikirim, isi submission tidak dapat diubah kembali.</span>
                    </div>
                </div>
            </div>

            {{-- Right Column: Writing Input Form --}}
            <div class="lg:col-span-8 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <form method="POST" action="{{ route('formative.challenges.submit', $challenge) }}" class="flex flex-col gap-4">
                    @csrf

                    {{-- Writing Header --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#ffebdb] text-[#c2410c]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <h3 class="text-sm font-bold text-neutral-800">Pola input Writing</h3>
                                <p class="text-[10.5px] text-gray-500">Teks wajib · tulis jawaban secara mandiri</p>
                            </div>
                        </div>
                        <span id="word-badge" class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-[#4f7dff]">
                            <span id="word-count">0</span> / 150 kata
                        </span>
                    </div>

                    {{-- Textarea Input --}}
                    <div class="flex flex-col gap-1.5">
                        <textarea
                            id="content_text"
                            name="content_text"
                            rows="10"
                            required
                            oninput="updateWordCount(this)"
                            placeholder="Tuliskan jawaban paragraf Bahasa Inggris kamu di sini sesuai topik instruksi..."
                            class="w-full rounded-xl border border-slate-200 bg-[#f6f8fc] p-4 text-xs font-normal leading-6 text-neutral-800 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500 placeholder:text-gray-400"
                        >{{ old('content_text') }}</textarea>
                        @error('content_text')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Action Row --}}
                    <div class="flex items-center justify-between pt-2">
                        <p class="text-[11px] text-gray-400">Pastikan membaca ulang sebelum mengirim.</p>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 h-10 text-xs font-bold text-white transition hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Kirim Submission</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateWordCount(textarea) {
            const text = textarea.value.trim();
            const words = text ? text.split(/\s+/).length : 0;
            document.getElementById('word-count').innerText = words;
        }
    </script>
</x-app-layout>
