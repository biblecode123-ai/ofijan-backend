<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'deadline',
        'amount',
        'requirements',
        'provider',
        'contact_info',
        'application_link',
        'scholarship_type_id',
    ];

    protected $casts = [
        'deadline' => 'date',
        'amount' => 'decimal:2',
    ];

    public function scholarshipType()
    {
        return $this->belongsTo(ScholarshipType::class, 'scholarship_type_id');
    }

    public function telegramScholarshipNotifications()
    {
        return $this->hasMany(TelegramScholarshipNotification::class, 'scholarship_id');
    }
}
