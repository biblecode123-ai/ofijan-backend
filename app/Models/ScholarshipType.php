<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipType extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    public function scholarships()
    {
        return $this->hasMany(Scholarship::class);
    }

    public function studentScholarshipPreferences()
    {
        return $this->hasMany(StudentScholarshipPreference::class, 'scholarship_type_id');
    }
}
