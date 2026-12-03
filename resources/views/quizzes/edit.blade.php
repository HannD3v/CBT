@php
    $rawQuestions = old('questions', $quiz->questions->toArray());
    if (empty($rawQuestions)) {
        $rawQuestions = [[
            'question_text' => '',
            'answers' => ['', '', '', ''],
            'correct_answer' => null,
        ]];
    }
    $builderQuestions = collect($rawQuestions)->map(function ($question): array {
        $answersRaw = $question['answers'] ?? [];
        $answers = collect($answersRaw)
            ->map(fn ($answer): string => is_array($answer) ? (string) ($answer['answer_text'] ?? '') : (string) $answer)
            ->values()
            ->all();

        $correctAnswer = $question['correct_answer'] ?? null;
        if ($correctAnswer === null) {
            foreach ($answersRaw as $key => $answer) {
                if (is_array($answer) && !empty($answer['is_correct'])) {
                    $correctAnswer = $key;
                    break;
                }
            }
        }

        return [
            'question_text' => (string) ($question['question_text'] ?? ''),
            'answers' => $answers,
            'correct_answer' => $correctAnswer,
        ];
    })->all();
@endphp

<x-app-layout :title="'Builder Soal'" :activeMenu="'quizzes'">
    <form id="quiz-builder" method="POST" action="{{ route('quizzes.update', $quiz) }}" class="flex flex-col gap-5">
        @csrf
        @method('PUT')

        @if(session('success'))
            <div class="flex items-center gap-2.5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-xs font-medium text-green-800">
                <svg class="size-4 shrink-0 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Builder Soal</h1>
                <p class="text-sm leading-5 text-gray-500">Buat evaluasi pilihan ganda. Setiap soal harus memiliki tepat satu jawaban benar.</p>
            </div>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                Simpan
            </button>
        </div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="title" class="text-xs font-semibold text-neutral-800">Judul <span class="text-red-700">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $quiz->title) }}" placeholder="Diagnostic Awal Program" class="h-11 w-full rounded-xl bg-white px-3.5 text-xs text-neutral-800 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                @error('title')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-1 flex-col gap-1.5">
                <label for="type" class="text-xs font-semibold text-neutral-800">Tipe <span class="text-red-700">*</span></label>
                <div class="relative">
                    <select id="type" name="type" class="h-11 w-full appearance-none rounded-xl bg-white px-3.5 pr-9 text-xs text-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('type') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                        <option value="quiz" @selected(old('type', $quiz->type) === 'quiz')>Quiz</option>
                        <option value="diagnostic" @selected(old('type', $quiz->type) === 'diagnostic')>Diagnostic</option>
                    </select>
                    <div class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-500">
                        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"></path>
                        </svg>
                    </div>
                </div>
                @error('type')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-1 flex-col gap-1.5">
                <label for="material_id" class="text-xs font-semibold text-neutral-800">Materi Terkait (opsional)</label>
                <div class="relative">
                    <select id="material_id" name="material_id" class="h-11 w-full appearance-none rounded-xl bg-white px-3.5 pr-9 text-xs text-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 outline outline-1 outline-offset-[-1px] outline-slate-200">
                        <option value="">Tidak terkait materi</option>
                        @foreach($materials as $material)
                            <option value="{{ $material->id }}" @selected((string) old('material_id', $quiz->material_id ?? '') === (string) $material->id)>{{ $material->title }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-500">
                        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-xs font-normal leading-4 text-gray-500">Opsional untuk Diagnostic.</p>
                @error('material_id')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-neutral-800">Daftar Soal</h2>
            <span id="question-count" class="rounded-[999px] bg-indigo-100 px-2.5 py-[5px] text-xs font-semibold text-blue-600">{{ count($builderQuestions) }} soal</span>
        </div>

        <div id="questions-container" class="flex flex-col gap-2.5">
            @foreach($builderQuestions as $questionIndex => $question)
                @include('quizzes.partials.question-card', [
                    'questionIndex' => $questionIndex,
                    'questionText' => $question['question_text'],
                    'answers' => $question['answers'],
                    'correctAnswer' => $question['correct_answer'],
                ])
            @endforeach
        </div>
        @error('questions')
            <p class="text-xs leading-4 text-red-700">{{ $message }}</p>
        @enderror
        @foreach($errors->get('questions.*') as $messages)
            @foreach($messages as $message)
                <p class="text-xs leading-4 text-red-700">{{ $message }}</p>
            @endforeach
        @endforeach

        <div class="flex flex-wrap items-center justify-between gap-3">
            <button type="button" id="add-question" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 transition hover:bg-slate-50">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                </svg>
                + Tambah Soal
            </button>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                Simpan Quiz
            </button>
        </div>
    </form>

    <template id="question-template">
        @include('quizzes.partials.question-card', [
            'questionIndex' => '__INDEX__',
            'questionText' => '',
            'answers' => ['', '', '', ''],
            'correctAnswer' => null,
        ])
    </template>

    {{-- Script builder soal dinamis: tambah/hapus soal, pilihan jawaban, dan penanda jawaban benar --}}
    <script>
        (function () {
            const container = document.getElementById('questions-container');
            const template = document.getElementById('question-template');
            const count = document.getElementById('question-count');

            function resetRow(row) {
                row.classList.remove('bg-green-100', 'outline-green-700', 'bg-slate-50', 'outline-slate-200');
                row.classList.add('bg-slate-50', 'outline-slate-200');

                const visual = row.querySelector('.radio-visual');
                visual.classList.remove('border-[1.5px]', 'border-gray-400', 'hover:border-green-600', 'border-[5px]', 'border-green-700');
                visual.classList.add('border-[1.5px]', 'border-gray-400', 'hover:border-green-600');

                const letter = row.querySelector('.answer-letter');
                letter.classList.remove('bg-green-700', 'text-white', 'bg-slate-200/80', 'text-gray-600', 'hover:bg-green-600', 'hover:text-white');
                letter.classList.add('bg-slate-200/80', 'text-gray-600', 'hover:bg-green-600', 'hover:text-white');

                const text = row.querySelector('.answer-text');
                text.classList.remove('font-semibold');
                text.classList.add('font-normal');

                const markBtn = row.querySelector('.mark-correct-btn');
                if (markBtn) {
                    markBtn.textContent = 'Jadikan Benar';
                    markBtn.classList.remove('bg-green-700', 'text-white');
                    markBtn.classList.add('bg-white', 'text-gray-500', 'outline', 'outline-1', 'outline-slate-200', 'hover:bg-green-50', 'hover:text-green-700', 'hover:outline-green-600');
                }

                const radio = row.querySelector('.correct-radio');
                radio.checked = false;
                radio.removeAttribute('checked');
            }

            function paintCorrect(row) {
                const card = row.closest('.question-card');

                card.querySelectorAll('.answer-row').forEach(function (item) {
                    const active = item === row;
                    item.classList.remove('bg-green-100', 'outline-green-700', 'bg-slate-50', 'outline-slate-200');
                    item.classList.add(active ? 'bg-green-100' : 'bg-slate-50', active ? 'outline-green-700' : 'outline-slate-200');

                    const visual = item.querySelector('.radio-visual');
                    visual.classList.remove('border-[1.5px]', 'border-gray-400', 'hover:border-green-600', 'border-[5px]', 'border-green-700');
                    visual.classList.add(active ? 'border-[5px]' : 'border-[1.5px]', active ? 'border-green-700' : 'border-gray-400');
                    if (!active) {
                        visual.classList.add('hover:border-green-600');
                    }

                    const letter = item.querySelector('.answer-letter');
                    letter.classList.remove('bg-green-700', 'text-white', 'bg-slate-200/80', 'text-gray-600', 'hover:bg-green-600', 'hover:text-white');
                    if (active) {
                        letter.classList.add('bg-green-700', 'text-white');
                    } else {
                        letter.classList.add('bg-slate-200/80', 'text-gray-600', 'hover:bg-green-600', 'hover:text-white');
                    }

                    const text = item.querySelector('.answer-text');
                    text.classList.toggle('font-semibold', active);
                    text.classList.toggle('font-normal', !active);

                    const markBtn = item.querySelector('.mark-correct-btn');
                    if (markBtn) {
                        markBtn.textContent = active ? 'Benar' : 'Jadikan Benar';
                        markBtn.classList.remove('bg-green-700', 'text-white', 'bg-white', 'text-gray-500', 'outline', 'outline-1', 'outline-slate-200', 'hover:bg-green-50', 'hover:text-green-700', 'hover:outline-green-600');
                        if (active) {
                            markBtn.classList.add('bg-green-700', 'text-white');
                        } else {
                            markBtn.classList.add('bg-white', 'text-gray-500', 'outline', 'outline-1', 'outline-slate-200', 'hover:bg-green-50', 'hover:text-green-700', 'hover:outline-green-600');
                        }
                    }

                    item.querySelector('.correct-radio').checked = active;
                });

                const status = card.querySelector('.correct-status');
                status.textContent = 'Tepat satu jawaban benar telah dipilih.';
                status.classList.remove('text-gray-500');
                status.classList.add('text-green-700');
            }

            function reindex() {
                container.querySelectorAll('.question-card').forEach(function (card, questionIndex) {
                    card.querySelector('.question-number').textContent = String(questionIndex + 1).padStart(2, '0');
                    card.querySelector('[data-question-text]').name = 'questions[' + questionIndex + '][question_text]';

                    card.querySelectorAll('.answer-row').forEach(function (row, answerIndex) {
                        const letter = String.fromCharCode(65 + answerIndex);
                        const text = row.querySelector('.answer-text');
                        const selector = row.querySelector('.correct-selector');

                        row.querySelector('.correct-radio').name = 'questions[' + questionIndex + '][correct_answer]';
                        row.querySelector('.correct-radio').value = answerIndex;
                        row.querySelector('.answer-letter').textContent = letter;
                        if (selector) {
                            selector.setAttribute('aria-label', 'Tandai pilihan ' + letter + ' sebagai jawaban benar');
                        }
                        text.name = 'questions[' + questionIndex + '][answers][' + answerIndex + ']';
                        text.placeholder = 'Jawaban ' + letter;
                    });
                });

                count.textContent = container.querySelectorAll('.question-card').length + ' soal';
            }

            container.addEventListener('change', function (event) {
                if (event.target.classList.contains('correct-radio')) {
                    paintCorrect(event.target.closest('.answer-row'));
                }
            });

            container.addEventListener('click', function (event) {
                const markCorrectBtn = event.target.closest('.mark-correct-btn');
                if (markCorrectBtn) {
                    paintCorrect(markCorrectBtn.closest('.answer-row'));
                    return;
                }

                const removeQuestion = event.target.closest('.remove-question');
                if (removeQuestion) {
                    removeQuestion.closest('.question-card').remove();
                    reindex();
                    return;
                }

                const removeAnswer = event.target.closest('.remove-answer');
                if (removeAnswer) {
                    const card = removeAnswer.closest('.question-card');
                    const rows = card.querySelectorAll('.answer-row');
                    if (rows.length <= 2) {
                        return;
                    }
                    const row = removeAnswer.closest('.answer-row');
                    const wasCorrect = row.querySelector('.correct-radio').checked;
                    row.remove();
                    if (wasCorrect) {
                        const status = card.querySelector('.correct-status');
                        status.textContent = 'Pilih tepat satu jawaban benar.';
                        status.classList.remove('text-green-700');
                        status.classList.add('text-gray-500');
                    }
                    reindex();
                    return;
                }

                const addAnswer = event.target.closest('.add-answer');
                if (addAnswer) {
                    const answersContainer = addAnswer.closest('.question-card').querySelector('.answers-container');
                    const rows = answersContainer.querySelectorAll('.answer-row');
                    const clone = rows[rows.length - 1].cloneNode(true);
                    resetRow(clone);
                    clone.querySelector('.answer-text').value = '';
                    answersContainer.appendChild(clone);
                    reindex();
                }
            });

            document.getElementById('add-question').addEventListener('click', function () {
                const card = template.content.firstElementChild.cloneNode(true);
                card.querySelectorAll('.answer-row').forEach(resetRow);
                container.appendChild(card);
                reindex();
            });

            reindex();
        })();
    </script>
</x-app-layout>
