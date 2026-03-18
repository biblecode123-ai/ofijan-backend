<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TelegramScholarshipNotification extends Model
{
    use HasFactory, SoftDeletes, DeltaSyncable;

    protected $fillable = [
        'scholarship_id',
        'student_id',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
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
            'scholarship_id',
            'student_id',
            'sent_at',
            'created_at',
            'updated_at',
        ];
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class, 'scholarship_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
