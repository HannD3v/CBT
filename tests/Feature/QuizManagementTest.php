<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_sees_quiz_table_and_can_filter_by_type(): void
    {
        $pembina = User::factory()->pembina()->create();
        $category = Category::factory()->create(['name' => 'Grammar']);
        $material = Material::create([
            'category_id' => $category->id,
            'created_by' => $pembina->id,
            'title' => 'Simple Present Tense',
            'content' => 'Konten grammar.',
        ]);

        $quiz = Quiz::create([
            'material_id' => $material->id,
            'created_by' => $pembina->id,
            'title' => 'Quiz 01 · Simple Present Tense',
            'type' => 'quiz',
        ]);
        Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Soal 1']);

        Quiz::create([
            'created_by' => $pembina->id,
            'title' => 'Diagnostic Awal',
            'type' => 'diagnostic',
        ]);

        $this->actingAs($pembina)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertViewIs('quizzes.pembina')
            ->assertSee('Kelola Quiz pilihan ganda')
            ->assertSee('Buat Quiz')
            ->assertSee('2 Quiz')
            ->assertSee('Quiz 01 · Simple Present Tense')
            ->assertSee('Diagnostic Awal')
            ->assertSee('Simple Present Tense')
            ->assertSee('Rekap')
            ->assertSee('1');

        $this->actingAs($pembina)
            ->get(route('quizzes.index', ['type' => 'diagnostic']))
            ->assertOk()
            ->assertViewIs('quizzes.pembina')
            ->assertSee('Diagnostic Awal')
            ->assertDontSee('Quiz 01 · Simple Present Tense');
    }

    public function test_pembina_can_edit_quiz_and_view_recap(): void
    {
        $pembina = User::factory()->pembina()->create();
        $siswa = User::factory()->siswa()->create(['name' => 'Moh. Khanapi']);
        $quiz = Quiz::create([
            'created_by' => $pembina->id,
            'title' => 'Diagnostic Awal',
            'type' => 'diagnostic',
        ]);

        foreach (['Pertanyaan 1', 'Pertanyaan 2'] as $questionText) {
            $question = Question::create(['quiz_id' => $quiz->id, 'question_text' => $questionText]);
            Answer::create(['question_id' => $question->id, 'answer_text' => 'Jawaban benar', 'is_correct' => true]);
            Answer::create(['question_id' => $question->id, 'answer_text' => 'Jawaban salah', 'is_correct' => false]);
        }

        $this->actingAs($pembina)
            ->get(route('quizzes.edit', $quiz))
            ->assertOk()
            ->assertSee('Builder Soal')
            ->assertSee('2 soal')
            ->assertSee('Pertanyaan 1')
            ->assertSee('correct-selector', false)
            ->assertSee('mark-correct-btn', false);

        $this->actingAs($pembina)
            ->put(route('quizzes.update', $quiz), [
                'title' => 'Diagnostic Tengah Program',
                'type' => 'diagnostic',
                'questions' => [
                    [
                        'question_text' => 'Which sentence uses the simple present tense correctly?',
                        'answers' => [
                            'She practice English every day.',
                            'She practices English every day.',
                            'She practicing English every day.',
                            'She is practice English every day.',
                        ],
                        'correct_answer' => 1,
                    ],
                    [
                        'question_text' => 'Choose the correct negative form for: They study on Sunday.',
                        'answers' => [
                            'They does not study on Sunday.',
                            'They not study on Sunday.',
                            'They do not study on Sunday.',
                            'They are not study on Sunday.',
                        ],
                        'correct_answer' => 2,
                    ],
                ],
            ])
            ->assertRedirect(route('quizzes.index'));

        $this->assertDatabaseHas('quizzes', ['title' => 'Diagnostic Tengah Program']);
        $this->assertDatabaseHas('questions', [
            'quiz_id' => $quiz->id,
            'question_text' => 'Which sentence uses the simple present tense correctly?',
        ]);
        $this->assertDatabaseHas('answers', [
            'answer_text' => 'She practices English every day.',
            'is_correct' => true,
        ]);
        $this->assertSame(2, $quiz->questions()->count());
        $this->assertSame(1, $quiz->questions()->first()->answers()->where('is_correct', true)->count());

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $siswa->id,
            'score' => 80,
            'submitted_at' => now(),
        ]);

        $this->actingAs($pembina)
            ->get(route('quizzes.results', $quiz))
            ->assertOk()
            ->assertSee('Rekap Quiz')
            ->assertSee('Moh. Khanapi')
            ->assertSee('80%');
    }

    public function test_builder_rejects_question_without_correct_answer(): void
    {
        $pembina = User::factory()->pembina()->create();
        $quiz = Quiz::create([
            'created_by' => $pembina->id,
            'title' => 'Quiz Tanpa Jawaban Benar',
            'type' => 'quiz',
        ]);

        $this->actingAs($pembina)
            ->put(route('quizzes.update', $quiz), [
                'title' => 'Quiz Tanpa Jawaban Benar',
                'type' => 'quiz',
                'questions' => [
                    [
                        'question_text' => 'Pertanyaan tanpa kunci jawaban?',
                        'answers' => ['Salah satu', 'Salah dua'],
                    ],
                ],
            ])
            ->assertSessionHasErrors('questions.0.correct_answer');
    }

    public function test_siswa_sees_student_quiz_view_and_cannot_edit(): void
    {
        $siswa = User::factory()->siswa()->create();
        $pembina = User::factory()->pembina()->create();
        $quiz = Quiz::create([
            'created_by' => $pembina->id,
            'title' => 'Quiz 01 · Simple Present Tense',
            'type' => 'quiz',
        ]);

        $this->actingAs($siswa)
            ->get(route('quizzes.index'))
            ->assertOk()
            ->assertViewIs('quizzes.index');

        $this->actingAs($siswa)
            ->get(route('quizzes.edit', $quiz))
            ->assertForbidden();
    }

    public function test_newly_created_quiz_builder_has_clickable_correct_option_selectors(): void
    {
        $pembina = User::factory()->pembina()->create();

        $response = $this->actingAs($pembina)->post(route('quizzes.store'), [
            'title' => 'Quiz Baru Builder',
            'type' => 'quiz',
        ]);

        $quiz = Quiz::where('title', 'Quiz Baru Builder')->firstOrFail();
        $response->assertRedirect(route('quizzes.edit', $quiz));

        $this->actingAs($pembina)
            ->get(route('quizzes.edit', $quiz))
            ->assertOk()
            ->assertSee('1 soal')
            ->assertSee('<label class="correct-selector', false)
            ->assertSee('Jadikan Benar');
    }
}
