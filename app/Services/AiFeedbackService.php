<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Challenge;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

// Service analisis tulisan Bahasa Inggris siswa dengan urutan fallback: Gemini -> Groq -> LanguageTool -> Lokal
class AiFeedbackService
{
    /**
     * Analyze a student's English writing submission and return structured feedback and score.
     *
     * @return array{feedback: string, score: float, provider: string}
     */
    // Jalankan evaluasi tulisan sesuai provider yang tersedia
    public function analyze(Challenge $challenge, string $contentText): array
    {
        $contentText = trim($contentText);
        $provider = (string) config('services.ai_feedback.provider', 'auto');

        // Prioritas 1: Google Gemini API jika API key tersedia
        if (in_array($provider, ['auto', 'gemini'], true)) {
            $geminiResult = $this->analyzeWithGemini($challenge, $contentText);
            if ($geminiResult !== null) {
                return $geminiResult;
            }
        }

        // Prioritas 2: Groq API jika Gemini tidak aktif/gagal dan Groq key tersedia
        if (in_array($provider, ['auto', 'groq'], true)) {
            $groqResult = $this->analyzeWithGroq($challenge, $contentText);
            if ($groqResult !== null) {
                return $groqResult;
            }
        }

        // Prioritas 3: LanguageTool Public API (gratis tanpa API key)
        if (config('services.ai_feedback.languagetool_enabled', true)) {
            $ltResult = $this->analyzeWithLanguageTool($challenge, $contentText);
            if ($ltResult !== null) {
                return $ltResult;
            }
        }

        // Prioritas 4: Analisis metrik lokal jika semua API luar tidak tersedia
        return $this->analyzeLocally($challenge, $contentText);
    }

    /**
     * @return array{feedback: string, score: float, provider: string}|null
     */
    private function analyzeWithGemini(Challenge $challenge, string $contentText): ?array
    {
        $apiKey = trim((string) config('services.ai_feedback.gemini_api_key', ''));
        if ($apiKey === '') {
            return null;
        }

        $model = trim((string) config('services.ai_feedback.gemini_model', 'gemini-3.5-flash-lite'));
        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            urlencode($model)
        );

        try {
            $response = Http::connectTimeout(5)
                ->timeout(20)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])
                ->post($endpoint, [
                    'contents' => [[
                        'parts' => [[
                            'text' => $this->buildPrompt($challenge, $contentText),
                        ]],
                    ]],
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Gemini AI feedback request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $rawText = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');

            return $this->parseAiResponse($rawText, 'gemini');
        } catch (Throwable $exception) {
            Log::warning('Gemini AI feedback exception', ['message' => $exception->getMessage()]);

            return null;
        }
    }

    /**
     * @return array{feedback: string, score: float, provider: string}|null
     */
    private function analyzeWithGroq(Challenge $challenge, string $contentText): ?array
    {
        $apiKey = trim((string) config('services.ai_feedback.groq_api_key', ''));
        if ($apiKey === '') {
            return null;
        }

        $model = trim((string) config('services.ai_feedback.groq_model', 'llama-3.3-70b-versatile'));

        try {
            $response = Http::connectTimeout(5)
                ->timeout(20)
                ->withToken($apiKey)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'temperature' => 0.4,
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an encouraging English writing tutor for Indonesian vocational high school (SMK) students. Always respond with valid JSON.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $this->buildPrompt($challenge, $contentText),
                        ],
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Groq AI feedback request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $rawText = (string) data_get($response->json(), 'choices.0.message.content', '');

            return $this->parseAiResponse($rawText, 'groq');
        } catch (Throwable $exception) {
            Log::warning('Groq AI feedback exception', ['message' => $exception->getMessage()]);

            return null;
        }
    }

    /**
     * Fallback to the free keyless LanguageTool public grammar API plus writing metrics.
     *
     * @return array{feedback: string, score: float, provider: string}|null
     */
    private function analyzeWithLanguageTool(Challenge $challenge, string $contentText): ?array
    {
        try {
            $response = Http::connectTimeout(4)
                ->timeout(10)
                ->asForm()
                ->post('https://api.languagetool.org/v2/check', [
                    'text' => $contentText,
                    'language' => 'en-US',
                ]);

            if (! $response->successful()) {
                Log::warning('LanguageTool feedback request failed', ['status' => $response->status()]);

                return null;
            }

            $matches = $response->json('matches', []);
            if (! is_array($matches)) {
                $matches = [];
            }

            return $this->buildMetricsFeedback($challenge, $contentText, $matches, 'languagetool');
        } catch (Throwable $exception) {
            Log::warning('LanguageTool feedback exception', ['message' => $exception->getMessage()]);

            return null;
        }
    }

    /**
     * Last-resort offline writing analyzer so submissions never fall back to a static placeholder.
     *
     * @return array{feedback: string, score: float, provider: string}
     */
    private function analyzeLocally(Challenge $challenge, string $contentText): array
    {
        return $this->buildMetricsFeedback($challenge, $contentText, [], 'local');
    }

    private function buildPrompt(Challenge $challenge, string $contentText): string
    {
        return <<<PROMPT
Evaluate the following student English writing submission for an Indonesian SMK (vocational high school) formative challenge.

Challenge Title: {$challenge->title}
Challenge Instruction: {$challenge->instruction}

Student Submission:
"""
{$contentText}
"""

Return ONLY a JSON object with this exact schema:
{
  "score": <number between 0 and 100>,
  "feedback": "<constructive feedback written in clear Indonesian with specific English examples from the student's text>"
}

Requirements for "feedback":
1. Ringkasan kualitas tulisan & kesesuaian dengan instruksi challenge.
2. Tata Bahasa (Grammar & Tenses): sebutkan kesalahan spesifik (jika ada) beserta contoh perbaikannya dalam Bahasa Inggris.
3. Kosakata & Alur Kalimat: beri apresiasi kekuatan tulisan dan 2-3 saran perbaikan konkret.
Keep the feedback concise, encouraging, and practical (around 4-7 lines).
PROMPT;
    }

    /**
     * @return array{feedback: string, score: float, provider: string}|null
     */
    private function parseAiResponse(string $rawText, string $provider): ?array
    {
        $trimmed = trim($rawText);
        if ($trimmed === '') {
            return null;
        }

        $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $trimmed) ?? $trimmed;
        $decoded = json_decode($cleaned, true);

        if (is_array($decoded) && isset($decoded['feedback']) && is_string($decoded['feedback'])) {
            $feedback = trim($decoded['feedback']);
            if ($feedback !== '') {
                $score = is_numeric($decoded['score'] ?? null)
                    ? max(0.0, min(100.0, round((float) $decoded['score'], 2)))
                    : 80.0;

                return [
                    'feedback' => $feedback,
                    'score' => $score,
                    'provider' => $provider,
                ];
            }
        }

        return [
            'feedback' => $trimmed,
            'score' => 80.0,
            'provider' => $provider,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $matches
     * @return array{feedback: string, score: float, provider: string}
     */
    private function buildMetricsFeedback(Challenge $challenge, string $contentText, array $matches, string $provider): array
    {
        $wordCount = str_word_count($contentText);
        $sentences = array_values(array_filter(
            preg_split('/[.!?]+/', $contentText) ?: [],
            static fn (string $sentence): bool => trim($sentence) !== ''
        ));
        $sentenceCount = max(1, count($sentences));
        $avgWordsPerSentence = round($wordCount / $sentenceCount, 1);

        $uniqueWords = collect(preg_split('/\W+/', strtolower($contentText)) ?: [])
            ->filter(static fn (string $word): bool => $word !== '')
            ->unique()
            ->count();
        $lexicalRatio = $wordCount > 0 ? round(($uniqueWords / $wordCount) * 100) : 0;

        $issueCount = count($matches);
        $baseScore = 62.0;
        if ($wordCount >= 100) {
            $baseScore += 18.0;
        } elseif ($wordCount >= 50) {
            $baseScore += 10.0;
        } elseif ($wordCount >= 20) {
            $baseScore += 5.0;
        }

        if ($sentenceCount >= 4) {
            $baseScore += 8.0;
        }
        if ($lexicalRatio >= 55) {
            $baseScore += 6.0;
        }

        $penalty = min(25.0, $issueCount * 3.5);
        $score = max(40.0, min(95.0, round($baseScore - $penalty, 2)));

        $lines = [];
        $lines[] = sprintf(
            'Ringkasan (%s): Tulisan terdiri dari %d kata dalam %d kalimat (rata-rata %.1f kata/kalimat, keragaman kosakata %d%%) untuk topik "%s".',
            $provider === 'languagetool' ? 'Analisis Tata Bahasa Otomatis' : 'Analisis Struktur Tulisan',
            $wordCount,
            $sentenceCount,
            $avgWordsPerSentence,
            $lexicalRatio,
            $challenge->title
        );

        if ($wordCount < 100) {
            $lines[] = sprintf(
                'Panjang Tulisan: Masih %d kata. Coba kembangkan ide pendukung dan contoh agar mendekati target 100–150 kata.',
                $wordCount
            );
        } else {
            $lines[] = 'Panjang Tulisan: Sudah memenuhi target jumlah kata dengan cukup baik.';
        }

        if ($issueCount > 0) {
            $lines[] = sprintf('Catatan Grammar & Ejaan (%d temuan):', $issueCount);
            foreach (array_slice($matches, 0, 4) as $match) {
                $offset = (int) ($match['offset'] ?? 0);
                $length = (int) ($match['length'] ?? 0);
                $snippet = $length > 0 ? trim(mb_substr($contentText, $offset, $length)) : '';
                $replacements = collect($match['replacements'] ?? [])->pluck('value')->take(2)->implode(' / ');
                $message = (string) ($match['message'] ?? 'Periksa struktur kalimat ini.');

                if ($snippet !== '' && $replacements !== '') {
                    $lines[] = sprintf('- "%s" -> saran: "%s" (%s)', $snippet, $replacements, $message);
                } elseif ($snippet !== '') {
                    $lines[] = sprintf('- "%s": %s', $snippet, $message);
                } else {
                    $lines[] = '- '.$message;
                }
            }
        } elseif ($provider === 'languagetool') {
            $lines[] = 'Tata Bahasa & Ejaan: Tidak ditemukan kesalahan ejaan atau tata bahasa mencolok pada pemeriksaan otomatis.';
        } else {
            $tips = [];
            if ($sentenceCount < 3) {
                $tips[] = 'pecah paragraf menjadi beberapa kalimat yang lebih jelas dengan tanda titik';
            }
            if (! preg_match('/^[A-Z]/', $contentText)) {
                $tips[] = 'awali kalimat pertama dengan huruf kapital';
            }
            if (! preg_match('/[.!?]$/', $contentText)) {
                $tips[] = 'akhiri kalimat terakhir dengan tanda baca (. / ! / ?)';
            }
            $tips[] = 'gunakan kata penghubung seperti "because", "however", atau "in addition" untuk alur yang lebih rapi';
            $lines[] = 'Saran Perbaikan: '.ucfirst(implode('; ', $tips)).'.';
        }

        return [
            'feedback' => implode("\n", $lines),
            'score' => $score,
            'provider' => $provider,
        ];
    }
}
