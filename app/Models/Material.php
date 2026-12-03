<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model materi belajar Bahasa Inggris
class Material extends Model
{
    protected $fillable = ['category_id', 'created_by', 'title', 'content'];

    // Relasi ke kategori materi
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke pembina pembuat materi
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi quiz yang terhubung dengan materi ini
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    // Relasi catatan progress siswa yang sudah membaca materi
    public function progress()
    {
        return $this->hasMany(MaterialProgress::class);
    }
}
