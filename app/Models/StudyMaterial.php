<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type', // 'blueprint', 'short_note', 'book', 'other'
        'file_path',
        'original_filename',
        'file_extension',
        'file_size',
        'department_id',
        'created_by',
        'is_active',
        'download_count',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
