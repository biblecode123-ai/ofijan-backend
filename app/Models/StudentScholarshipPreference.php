<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentScholarshipPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'scholarship_type_id',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function scholarshipType()
    {
        return $this->belongsTo(ScholarshipType::class);
    }
}
