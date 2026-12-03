<x-app-layout :title="'Pengerjaan Quiz'" :activeMenu="'quizzes'">
    @php
        $questions = $attempt->quiz->questions;
        $answered = $attempt->answers->pluck('answer_id', 'question_id');
        $total = $questions->count();
    @endphp

    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-2xl font-bold leading-8 text-neutral-800">{{ $attempt->quiz->title }}</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $total }} soal pilihan ganda · Estimasi {{ max(1, ceil($total * 1.2)) }} menit</p>
        </div>

        {{-- Form pengerjaan quiz siswa beserta navigasi nomor soal --}}
        <form method="POST" action="{{ route('quiz-attempts.submit', $attempt) }}" class="flex flex-col gap-4 lg:flex-row lg:items-start">
            @csrf
            <div class="min-w-0 flex-1 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="mb-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-neutral-800">{{ $total }} Soal</p>
                        <div class="mt-1.5 h-2 w-48 overflow-hidden rounded-full bg-slate-200 sm:w-96">
                            <div data-progress-bar class="h-full rounded-full bg-blue-500" style="width: {{ $total ? ($answered->count() / $total) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                    <span class="rounded-full bg-amber-100 px-2.5 py-1.5 text-xs font-semibold text-yellow-700">{{ $answered->count() }}/{{ $total }} terjawab</span>
                </div>

                <div class="flex flex-col gap-8">
                    @foreach($questions as $index => $question)
                        <section id="question-{{ $index + 1 }}" class="scroll-mt-24 border-t border-slate-100 pt-5 first:border-0 first:pt-0">
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold uppercase text-blue-500">Soal {{ $index + 1 }}</span>
                                <span class="text-[10px] text-gray-400">{{ $index + 1 }} dari {{ $total }}</span>
                            </div>
                            <p class="text-lg font-semibold leading-7 text-neutral-800">{{ $question->question_text }}</p>
                            <p class="mt-1 text-xs text-gray-500">Pilih satu jawaban yang paling tepat.</p>
                            <div class="mt-4 flex flex-col gap-2.5">
                                @foreach($question->answers as $answerIndex => $answer)
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-blue-300 hover:bg-indigo-100 has-[:checked]:border-blue-500 has-[:checked]:bg-indigo-100">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" data-question="{{ $question->id }}" class="size-4 accent-blue-500" @checked($answered->get($question->id) === $answer->id) required>
                                        <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-xs font-bold text-gray-500 has-[:checked]:bg-blue-500 has-[:checked]:text-white">{{ chr(65 + $answerIndex) }}</span>
                                        <span class="flex-1 text-xs text-neutral-800">{{ $answer->answer_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>

                <div class="mt-6 flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit" onclick="return confirm('Yakin submit jawaban?')" class="rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Submit Quiz</button>
                </div>
            </div>

            <aside class="w-full shrink-0 lg:w-72">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                    <h2 class="text-base font-bold text-neutral-800">Navigasi Soal</h2>
                    <div class="mt-3.5 grid grid-cols-5 gap-2">
                        @foreach($questions as $index => $question)
                            <a href="#question-{{ $index + 1 }}" data-nav-question="{{ $question->id }}" class="flex size-10 items-center justify-center rounded-lg border text-xs font-bold {{ $answered->has($question->id) ? 'border-slate-200 bg-green-100 text-green-700' : 'border-slate-200 bg-slate-50 text-gray-500' }}"><span data-progress-count>{{ $index + 1 }}</span></a>
                        @endforeach
                    </div>
                    <p class="mt-3.5 text-[10px] text-gray-500">Pilih soal untuk beralih</p>
                </div>
                <div class="mt-3.5 flex gap-3 rounded-xl bg-amber-100 p-3.5">
                    <span class="text-sm text-yellow-700">!</span>
                    <div class="flex-1">
                        <p class="text-xs font-bold text-neutral-800">Attempt terkunci setelah submit</p>
                        <p class="mt-1 text-xs leading-4 text-gray-500">Jawaban tidak dapat diubah setelah quiz dikirim. Periksa semua soal sebelum submit.</p>
                    </div>
                </div>
            </aside>
        </form>
    </div>
    <script>
        document.querySelectorAll('input[data-question]').forEach((input) => {
            input.addEventListener('change', () => {
                const questionId = input.dataset.question;
                const navigation = document.querySelector(`[data-nav-question="${questionId}"]`);
                navigation.className = 'flex size-10 items-center justify-center rounded-lg border border-slate-200 bg-green-100 text-xs font-bold text-green-700';
                // Update progress bar
                const answeredCount = document.querySelectorAll('input[data-question]:checked').length;
                const total = {{ $total }};
                const progressBar = document.querySelector('[data-progress-bar]');
                if (progressBar) {
                    progressBar.style.width = `${(answeredCount / total) * 100}%`;
                }
                // Update terjawab count
                const countEl = document.querySelector('.rounded-full.bg-amber-100');
                if (countEl) {
                    countEl.textContent = `${answeredCount}/${{ $total }} terjawab`;
                }
            });
        });
    </script>
</x-app-layout>
