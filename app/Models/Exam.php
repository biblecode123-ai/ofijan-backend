<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes, DeltaSyncable;

    protected $fillable = [
        'exam_title',
        'category_id',
        'exam_type',
        'total_time',
        'points_per_question',
        'created_by',
    ];

    protected $casts = [
        'total_time' => 'integer',
        'points_per_question' => 'integer',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the columns to sync for delta sync.
     * Only returns essential columns to minimize data transfer.
     */
    public function getSyncColumns(): array
    {
        return [
            'id',
            'exam_title',
            'category_id',
            'exam_type',
            'total_time',
            'points_per_question',
            'created_by',
            'created_at',
            'updated_at',
        ];
    }

    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Alias for createdBy relationship for backward compatibility
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class, 'exam_id');
    }

    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }
}
