<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model percobaan pengerjaan quiz oleh siswa beserta skor akhir
class QuizAttempt extends Model
{
    protected $fillable = ['quiz_id', 'user_id', 'score', 'submitted_at'];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(QuizAttemptAnswer::class, 'attempt_id');
    }
}
