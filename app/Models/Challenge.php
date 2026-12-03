<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model tantangan/soal Formative Writing
class Challenge extends Model
{
    protected $fillable = ['created_by', 'title', 'instruction'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
