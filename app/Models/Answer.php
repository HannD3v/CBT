<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model opsi jawaban untuk setiap pertanyaan (is_correct menandai jawaban benar)
class Answer extends Model
{
    protected $fillable = ['question_id', 'answer_text', 'is_correct'];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function attemptAnswers()
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }
}
