<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;

// Controller pemantauan progress belajar (ringkasan pribadi untuk siswa, rekap semua siswa untuk pembina)
class ProgressController extends Controller
{
    // Tampilkan halaman progress sesuai role user
    public function index()
    {
        $user = auth()->user();

        // Jika siswa, tampilkan progress materi, quiz, dan formative milik sendiri
        if ($user->role === 'siswa') {
            $materialProgress = MaterialProgress::with('material')->where('user_id', $user->id)->get();
            $quizAttempts = QuizAttempt::with('quiz')->where('user_id', $user->id)->latest()->get();
            $submissions = Submission::with('challenge')->where('user_id', $user->id)->latest()->get();

            $totalMaterials = Material::count();
            $completedMaterials = $materialProgress->count();
            $materialStats = [
                'total' => $totalMaterials,
                'completed' => $completedMaterials,
                'in_progress' => max($totalMaterials - $completedMaterials, 0),
                'percentage' => $totalMaterials ? round(($completedMaterials / $totalMaterials) * 100) : 0,
            ];

            return view('progress.siswa', compact('materialProgress', 'quizAttempts', 'submissions', 'materialStats'));
        }

        // Jika pembina, siapkan rekap seluruh siswa dengan filter kelas dan pencarian
        $classes = SchoolClass::withCount('students')->get();
        $totalMaterials = Material::count();

        $query = User::where('role', 'siswa')->with(['class', 'quizAttempts', 'materialProgress', 'submissions']);

        // Filter siswa berdasarkan kelas
        if (request()->filled('class_id')) {
            $query->where('class_id', request('class_id'));
        }

        // Pencarian siswa berdasarkan nama atau username
        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate(15)->withQueryString();

        return view('progress.pembina', compact('classes', 'students', 'totalMaterials'));
    }

    // Tampilkan rincian progress belajar satu siswa tertentu untuk pembina
    public function showStudent(User $student)
    {
        if ($student->role !== 'siswa') {
            abort(404);
        }

        $materials = Material::all();
        $totalMaterials = $materials->count();
        $materialProgress = MaterialProgress::with('material')->where('user_id', $student->id)->get();
        $quizAttempts = QuizAttempt::with('quiz')->where('user_id', $student->id)->latest()->get();
        $submissions = Submission::with('challenge')->where('user_id', $student->id)->latest()->get();

        $completedCount = $materialProgress->count();
        $progressPercentage = $totalMaterials > 0 ? round(($completedCount / $totalMaterials) * 100) : 0;

        return view('progress.student-detail', compact(
            'student',
            'materials',
            'totalMaterials',
            'materialProgress',
            'quizAttempts',
            'submissions',
            'completedCount',
            'progressPercentage'
        ));
    }
}
