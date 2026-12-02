<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FormativeAiFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_submission_uses_gemini_api_when_configured(): void
    {
        Http::preventStrayRequests();

        config()->set('services.ai_feedback', [
            'provider' => 'auto',
            'gemini_api_key' => 'test-gemini-key',
            'gemini_model' => 'gemini-3.5-flash-lite',
            'groq_api_key' => null,
            'groq_model' => 'llama-3.3-70b-versatile',
            'languagetool_enabled' => true,
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'score' => 87,
                                'feedback' => 'Struktur paragraf sudah jelas. Perbaiki "she go" menjadi "she goes".',
                            ]),
                        ]],
                    ],
                ]],
            ]),
        ]);

        $pembina = User::factory()->pembina()->create();
        $siswa = User::factory()->siswa()->create();
        $challenge = Challenge::create([
            'created_by' => $pembina->id,
            'title' => 'My Favorite Place',
            'instruction' => 'Describe your favorite place in English.',
        ]);

        $response = $this->actingAs($siswa)->post(route('formative.challenges.submit', $challenge), [
            'content_text' => 'My favorite place is Bandung because she go there every holiday with family.',
        ]);

        $submission = Submission::where('challenge_id', $challenge->id)
            ->where('user_id', $siswa->id)
            ->firstOrFail();

        $response->assertRedirect(route('formative.submissions.show', $submission));
        $this->assertSame('Struktur paragraf sudah jelas. Perbaiki "she go" menjadi "she goes".', $submission->ai_feedback);
        $this->assertSame('87.00', (string) $submission->ai_assistance_score);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'generativelanguage.googleapis.com')
                && $request->hasHeader('x-goog-api-key', 'test-gemini-key');
        });
    }

    public function test_submission_falls_back_to_languagetool_when_no_llm_key_is_set(): void
    {
        Http::preventStrayRequests();

        config()->set('services.ai_feedback', [
            'provider' => 'auto',
            'gemini_api_key' => null,
            'gemini_model' => 'gemini-3.5-flash-lite',
            'groq_api_key' => null,
            'groq_model' => 'llama-3.3-70b-versatile',
            'languagetool_enabled' => true,
        ]);

        Http::fake([
            'https://api.languagetool.org/v2/check' => Http::response([
                'matches' => [[
                    'message' => 'Did you mean "goes"?',
                    'offset' => 11,
                    'length' => 2,
                    'replacements' => [['value' => 'goes']],
                ]],
            ]),
        ]);

        $pembina = User::factory()->pembina()->create();
        $siswa = User::factory()->siswa()->create();
        $challenge = Challenge::create([
            'created_by' => $pembina->id,
            'title' => 'Daily Routine',
            'instruction' => 'Write about your daily routine.',
        ]);

        $this->actingAs($siswa)->post(route('formative.challenges.submit', $challenge), [
            'content_text' => 'My brother go to school at seven every morning by motorcycle.',
        ])->assertRedirect();

        $submission = Submission::where('challenge_id', $challenge->id)
            ->where('user_id', $siswa->id)
            ->firstOrFail();

        $this->assertNotNull($submission->ai_feedback);
        $this->assertStringContainsString('Analisis Tata Bahasa Otomatis', $submission->ai_feedback);
        $this->assertStringContainsString('goes', $submission->ai_feedback);
        $this->assertNotNull($submission->ai_assistance_score);
    }

    public function test_submission_still_generates_local_feedback_when_external_apis_fail(): void
    {
        Http::preventStrayRequests();

        config()->set('services.ai_feedback', [
            'provider' => 'auto',
            'gemini_api_key' => 'broken-key',
            'gemini_model' => 'gemini-3.5-flash-lite',
            'groq_api_key' => null,
            'groq_model' => 'llama-3.3-70b-versatile',
            'languagetool_enabled' => true,
        ]);

        Http::fake([
            '*' => Http::failedConnection(),
        ]);

        $pembina = User::factory()->pembina()->create();
        $siswa = User::factory()->siswa()->create();
        $challenge = Challenge::create([
            'created_by' => $pembina->id,
            'title' => 'Future Career',
            'instruction' => 'Explain your future career goals.',
        ]);

        $this->actingAs($siswa)->post(route('formative.challenges.submit', $challenge), [
            'content_text' => 'I want to become a backend developer because I enjoy building reliable web systems.',
        ])->assertRedirect();

        $submission = Submission::where('challenge_id', $challenge->id)
            ->where('user_id', $siswa->id)
            ->firstOrFail();

        $this->assertStringContainsString('Analisis Struktur Tulisan', (string) $submission->ai_feedback);
        $this->assertNotNull($submission->ai_assistance_score);
    }

    public function test_owner_and_pembina_can_regenerate_ai_feedback_but_other_students_cannot(): void
    {
        Http::preventStrayRequests();

        config()->set('services.ai_feedback', [
            'provider' => 'auto',
            'gemini_api_key' => 'test-gemini-key',
            'gemini_model' => 'gemini-3.5-flash-lite',
            'groq_api_key' => null,
            'groq_model' => 'llama-3.3-70b-versatile',
            'languagetool_enabled' => true,
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'score' => 91,
                                'feedback' => 'Kosakata bervariasi dan alur kalimat sangat baik.',
                            ]),
                        ]],
                    ],
                ]],
            ]),
        ]);

        $pembina = User::factory()->pembina()->create();
        $owner = User::factory()->siswa()->create();
        $otherStudent = User::factory()->siswa()->create();
        $challenge = Challenge::create([
            'created_by' => $pembina->id,
            'title' => 'My Hobby',
            'instruction' => 'Describe your favorite hobby.',
        ]);
        $submission = Submission::create([
            'challenge_id' => $challenge->id,
            'user_id' => $owner->id,
            'status' => 'menunggu',
            'content_text' => 'Reading technology articles helps me improve my English comprehension every week.',
        ]);

        $this->actingAs($otherStudent)
            ->post(route('formative.submissions.ai-feedback', $submission))
            ->assertForbidden();

        $this->actingAs($owner)
            ->post(route('formative.submissions.ai-feedback', $submission))
            ->assertRedirect(route('formative.submissions.show', $submission));

        $submission->refresh();
        $this->assertSame('Kosakata bervariasi dan alur kalimat sangat baik.', $submission->ai_feedback);
        $this->assertSame('91.00', (string) $submission->ai_assistance_score);

        $this->actingAs($pembina)
            ->post(route('formative.submissions.ai-feedback', $submission))
            ->assertRedirect(route('formative.submissions.show', $submission));
    }
}
