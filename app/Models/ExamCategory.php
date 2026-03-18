<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function topics()
    {
        // Note: category_id was removed from topics table in migration 2026_03_12_000009
        // This relationship is kept for reference but won't work
        return $this->hasMany(Topic::class, 'category_id');
    }

    public function exams()
    {
        return $this->hasMany(Exam::class, 'category_id');
    }
}
