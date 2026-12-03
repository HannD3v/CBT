<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Submission;
use App\Services\AiFeedbackService;
use Illuminate\Http\Request;

// Controller Formative Writing (daftar challenge, kirim jawaban + AI feedback, dan penilaian pembina)
class FormativeController extends Controller
{
    // Tampilkan halaman utama formative sesuai role pembina atau siswa
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'pembina') {
            $challenges = Challenge::withCount([
                'submissions',
                'submissions as pending_count' => fn ($query) => $query->whereIn('status', ['menunggu', 'sedang dikerjakan']),
            ])->latest()->get();

            $submissions = Submission::with(['challenge', 'user'])->latest()->get();
            $stats = [
                'total' => $challenges->count(),
                'processing' => $submissions->whereIn('status', ['menunggu', 'sedang dikerjakan'])->count(),
                'graded' => $submissions->where('status', 'selesai')->count(),
            ];

            return view('formative.pembina', compact('challenges', 'submissions', 'stats'));
        }

        $challenges = Challenge::with(['submissions' => fn ($query) => $query->where('user_id', $user->id)->latest()])
            ->latest()
            ->get();

        $submissions = Submission::where('user_id', $user->id)->get();
        $stats = [
            'total' => $challenges->count(),
            'processing' => $submissions->whereIn('status', ['menunggu', 'sedang dikerjakan'])->count(),
            'graded' => $submissions->where('status', 'selesai')->count(),
        ];

        return view('formative.index', compact('challenges', 'stats'));
    }

    // Tampilkan halaman pengerjaan challenge (atau langsung ke hasil jika sudah submit)
    public function showChallenge(Challenge $challenge)
    {
        $user = auth()->user();

        // Jika siswa sudah pernah submit challenge ini, langsung arahkan ke hasil
        $existing = Submission::where('challenge_id', $challenge->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()->route('formative.submissions.show', $existing);
        }

        return view('formative.work', compact('challenge'));
    }

    // Simpan jawaban writing siswa sekaligus jalankan analisis AI Feedback otomatis
    public function submit(Request $request, Challenge $challenge, AiFeedbackService $aiFeedback)
    {
        $request->validate([
            'content_text' => 'required|string|min:10',
        ]);

        $user = auth()->user();

        // Cegah pengiriman ganda untuk challenge yang sama
        $existing = Submission::where('challenge_id', $challenge->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()->route('formative.submissions.show', $existing);
        }

        $contentText = $request->string('content_text')->toString();
        $analysis = $aiFeedback->analyze($challenge, $contentText); // Evaluasi tata bahasa & skor AI

        $submission = Submission::create([
            'challenge_id' => $challenge->id,
            'user_id' => $user->id,
            'status' => 'menunggu',
            'content_text' => $contentText,
            'ai_feedback' => $analysis['feedback'],
            'ai_assistance_score' => $analysis['score'],
        ]);

        return redirect()->route('formative.submissions.show', $submission)->with('success', 'Submission writing berhasil dikirim.');
    }

    // Jalankan ulang analisis AI Feedback untuk submission yang sudah ada
    public function regenerateAiFeedback(Submission $submission, AiFeedbackService $aiFeedback)
    {
        if ($submission->user_id !== auth()->id() && auth()->user()->role !== 'pembina') {
            abort(403);
        }

        $submission->loadMissing('challenge');
        $analysis = $aiFeedback->analyze($submission->challenge, $submission->content_text);

        $submission->update([
            'ai_feedback' => $analysis['feedback'],
            'ai_assistance_score' => $analysis['score'],
        ]);

        return redirect()
            ->route('formative.submissions.show', $submission)
            ->with('success', 'AI Feedback berhasil diperbarui.');
    }

    // Tampilkan detail hasil writing, AI feedback, dan form nilai pembina
    public function show(Submission $submission)
    {
        if ($submission->user_id !== auth()->id() && auth()->user()->role !== 'pembina') {
            abort(403);
        }

        $submission->load(['challenge', 'user', 'reviewer']);

        return view('formative.show', compact('submission'));
    }

    // Simpan nilai akhir dan komentar resmi dari pembina
    public function grade(Request $request, Submission $submission)
    {
        if (auth()->user()->role !== 'pembina') {
            abort(403);
        }

        $request->validate([
            'teacher_score' => 'required|numeric|min:0|max:100',
            'teacher_comment' => 'nullable|string',
        ]);

        $submission->update([
            'teacher_score' => $request->teacher_score,
            'teacher_comment' => $request->teacher_comment,
            'reviewed_by' => auth()->id(),
            'status' => 'selesai',
        ]);

        return redirect()->route('formative.submissions.show', $submission)->with('success', 'Nilai dan komentar berhasil disimpan.');
    }
}
