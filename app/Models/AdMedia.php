<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'ad_id',
        'url',
        'media_type',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
