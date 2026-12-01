@php
    $number = is_numeric($questionIndex) ? str_pad((string) ($questionIndex + 1), 2, '0', STR_PAD_LEFT) : '__NUMBER__';
@endphp

<div class="question-card flex flex-col gap-2.5 rounded-2xl bg-white p-3.5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200" data-question-index="{{ $questionIndex }}">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <div class="question-number flex size-7 items-center justify-center rounded-lg bg-indigo-100 text-xs font-bold text-blue-600">{{ $number }}</div>
            <span class="text-xs font-bold text-neutral-800">Pertanyaan pilihan ganda</span>
        </div>
        <button type="button" class="remove-question text-xs font-semibold text-red-700 hover:text-red-800">Hapus soal</button>
    </div>

    <input type="text" data-question-text name="questions[{{ $questionIndex }}][question_text]" value="{{ $questionText }}" placeholder="Tulis pertanyaan..." class="h-9 w-full rounded-lg bg-white px-3 text-xs text-neutral-800 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 outline outline-1 outline-offset-[-1px] outline-slate-200">

    <div class="answers-container flex flex-col gap-1.5">
        @foreach($answers as $answerKey => $answerText)
            @php
                $isCorrect = (string) $answerKey === (string) $correctAnswer;
                $letter = is_numeric($answerKey) ? chr(65 + (int) $answerKey) : '__LETTER__';
            @endphp
            <div class="answer-row flex h-9 items-center gap-2 rounded-lg px-2.5 outline outline-1 outline-offset-[-1px] {{ $isCorrect ? 'bg-green-100 outline-green-700' : 'bg-slate-50 outline-slate-200' }}" data-answer-index="{{ $answerKey }}">
                <input type="radio" class="correct-radio sr-only" name="questions[{{ $questionIndex }}][correct_answer]" value="{{ $answerKey }}" @checked($isCorrect)>
                <span class="radio-visual size-3.5 shrink-0 rounded-full bg-white {{ $isCorrect ? 'border-4 border-green-700' : 'border-[1.5px] border-gray-400' }}"></span>
                <span class="answer-letter flex size-5 shrink-0 items-center justify-center rounded-md text-[10px] font-bold {{ $isCorrect ? 'bg-green-700 text-white' : 'bg-slate-50 text-gray-500' }}">{{ $letter }}</span>
                <input type="text" class="answer-text flex-1 bg-transparent text-xs text-neutral-800 placeholder:text-gray-500 focus:outline-none {{ $isCorrect ? 'font-semibold' : 'font-normal' }}" name="questions[{{ $questionIndex }}][answers][{{ $answerKey }}]" value="{{ $answerText }}" placeholder="Jawaban {{ $letter }}">
                <button type="button" class="remove-answer flex size-3 shrink-0 items-center justify-center text-gray-400 hover:text-red-700" title="Hapus pilihan">
                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"></path>
                    </svg>
                </button>
            </div>
        @endforeach
    </div>

    <div class="flex items-center justify-between gap-3">
        <span class="correct-status text-[10px] font-normal {{ $correctAnswer !== null ? 'text-green-700' : 'text-gray-500' }}">{{ $correctAnswer !== null ? 'Tepat satu jawaban benar telah dipilih.' : 'Pilih tepat satu jawaban benar.' }}</span>
        <button type="button" class="add-answer text-xs font-semibold text-blue-600 hover:text-blue-700">+ Tambah Pilihan</button>
    </div>
</div>
