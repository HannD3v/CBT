<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model rincian jawaban yang dipilih siswa pada setiap soal quiz
class QuizAttemptAnswer extends Model
{
    protected $fillable = ['attempt_id', 'question_id', 'answer_id', 'is_correct'];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function attempt()
    {
        return $this->belongsTo(QuizAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }
}
