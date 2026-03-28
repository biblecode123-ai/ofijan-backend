<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamMode extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get all exam attempts using this mode.
     */
    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_mode_id');
    }
}
