<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model quiz dan diagnostic test
class Quiz extends Model
{
    protected $fillable = ['material_id', 'created_by', 'title', 'type'];

    // Relasi ke materi terkait (opsional)
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    // Relasi ke pembina pembuat quiz
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi daftar soal di dalam quiz
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // Relasi riwayat pengerjaan quiz oleh siswa
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
