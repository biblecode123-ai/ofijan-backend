<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdAuditLog extends Model
{
    protected $fillable = ['action', 'entity_type', 'entity_id', 'user_id', 'changes', 'reason', 'ip_address'];

    protected $casts = [
        'changes' => 'array',
        'entity_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
