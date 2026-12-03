<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model pertanyaan pilihan ganda pada quiz
class Question extends Model
{
    protected $fillable = ['quiz_id', 'question_text'];

    // Relasi ke quiz induk
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function attemptAnswers()
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }
}
