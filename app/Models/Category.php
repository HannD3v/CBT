<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model kategori materi (Grammar, Vocabulary, Reading, Writing, Listening)
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}
