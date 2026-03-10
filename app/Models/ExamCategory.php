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
        return $this->hasMany(Topic::class, 'category_id');
    }

    public function exams()
    {
        return $this->hasMany(Exam::class, 'category_id');
    }
}
