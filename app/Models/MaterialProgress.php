<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model pencatatan materi yang sudah dibaca/diselesaikan siswa
class MaterialProgress extends Model
{
    protected $fillable = ['user_id', 'material_id', 'status', 'completed_at'];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
