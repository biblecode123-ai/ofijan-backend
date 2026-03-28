<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function topics()
    {
        // Note: category_id was removed from topics table in migration 2026_03_12_000009
        // Topics are no longer directly linked to exam categories
        // Instead, topics are linked through exams which have category_id
        return $this->hasManyThrough(
            Topic::class,
            Exam::class,
            'category_id',
            'id',
            'id',
            'id'
        )->distinct();
    }

    public function exams()
    {
        return $this->hasMany(Exam::class, 'category_id');
    }
}
