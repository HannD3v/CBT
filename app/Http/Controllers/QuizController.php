<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

// Controller manajemen quiz & diagnostic test (builder soal untuk pembina, daftar untuk siswa)
class QuizController extends Controller
{
    // Tampilkan daftar quiz sesuai role user
    public function index(Request $request): View
    {
        return view($this->indexView(), $this->indexViewData($request));
    }

    // Pilih view daftar quiz untuk pembina atau siswa
    private function indexView(): string
    {
        return auth()->user()->role === 'pembina' ? 'quizzes.pembina' : 'quizzes.index';
    }

    /** @return array<string, mixed> */
    // Ambil daftar quiz beserta jumlah soal, filter tipe (quiz/diagnostic), dan urutan terbaru
    private function indexViewData(Request $request): array
    {
        // withCount('questions') menghitung jumlah soal langsung di SQL menjadi $quiz->questions_count
        $query = Quiz::with('material')->withCount('questions');

        // Filter berdasarkan tipe quiz jika dipilih
        if (in_array($request->input('type'), ['quiz', 'diagnostic'], true)) {
            $query->where('type', $request->input('type'));
        }

        $quizzes = $query->latest()->paginate(15);

        return compact('quizzes');
    }

    // Tampilkan form pembuatan quiz baru
    public function create(): View
    {
        $materials = Material::orderBy('title')->get();

        return view('quizzes.create', compact('materials'));
    }

    // Simpan header quiz baru lalu arahkan ke builder soal (edit)
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'material_id' => 'nullable|exists:materials,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:quiz,diagnostic',
        ]);

        $validated['created_by'] = auth()->id();
        $quiz = Quiz::create($validated);

        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Quiz berhasil dibuat. Silakan tambahkan soal.');
    }

    // Tampilkan detail quiz beserta daftar soal dan pilihan jawabannya
    public function show(Quiz $quiz): View
    {
        $quiz->load(['material', 'questions.answers']);

        return view('quizzes.show', compact('quiz'));
    }

    // Tampilkan halaman builder soal untuk mengubah judul dan daftar pertanyaan quiz
    public function edit(Quiz $quiz): View
    {
        $quiz->load('questions.answers');
        $materials = Material::orderBy('title')->get();

        return view('quizzes.edit', compact('quiz', 'materials'));
    }

    // Simpan pembaruan quiz dan seluruh soal beserta tepat satu jawaban benar per soal
    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'material_id' => 'nullable|exists:materials,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:quiz,diagnostic',
            'questions' => 'required|array|min:1',
            'questions.*.question_text' => 'required|string',
            'questions.*.answers' => 'required|array|min:2',
            'questions.*.answers.*' => 'required|string',
            'questions.*.correct_answer' => 'required|integer|min:0',
        ]);

        // Pastikan indeks jawaban benar ada di daftar pilihan jawaban soal tersebut
        foreach ($validated['questions'] as $index => $questionData) {
            if (! array_key_exists((int) $questionData['correct_answer'], $questionData['answers'])) {
                throw ValidationException::withMessages([
                    "questions.{$index}.correct_answer" => 'Pilih salah satu jawaban sebagai jawaban benar.',
                ]);
            }
        }

        $quiz->update([
            'material_id' => $validated['material_id'] ?? null,
            'title' => $validated['title'],
            'type' => $validated['type'],
        ]);

        // Ganti seluruh soal lama dengan susunan soal terbaru dari builder
        $quiz->questions()->delete();

        foreach ($validated['questions'] as $questionData) {
            $question = $quiz->questions()->create([
                'question_text' => $questionData['question_text'],
            ]);

            foreach ($questionData['answers'] as $answerIndex => $answerText) {
                $question->answers()->create([
                    'answer_text' => $answerText,
                    // (int) mengubah string indeks menjadi integer agar perbandingan ketat === akurat
                    'is_correct' => $answerIndex === (int) $questionData['correct_answer'],
                ]);
            }
        }

        return redirect()->route('quizzes.index')->with('success', 'Quiz berhasil diperbarui.');
    }

    // Tampilkan rekap nilai seluruh percobaan siswa yang diurutkan dari submit terbaru
    public function results(Quiz $quiz): View
    {
        $quiz->load('material');
        $attempts = $quiz->attempts()->with('user')->latest('submitted_at')->get();

        return view('quizzes.results', compact('quiz', 'attempts'));
    }

    // Tambahkan satu soal baru langsung dari halaman detail quiz
    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'answers' => 'required|array|min:2',
            'answers.*.answer_text' => 'required|string',
            'correct_answer' => 'required|integer',
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $validated['question_text'],
        ]);

        foreach ($validated['answers'] as $index => $answerData) {
            Answer::create([
                'question_id' => $question->id,
                'answer_text' => $answerData['answer_text'],
                'is_correct' => $index == $validated['correct_answer'],
            ]);
        }

        return back()->with('success', 'Soal berhasil ditambahkan.');
    }

    // Hapus quiz dari database
    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()->route('quizzes.index')->with('success', 'Quiz berhasil dihapus.');
    }
}
