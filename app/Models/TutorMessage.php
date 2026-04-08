<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\TutorMessage
 *
 * @property int $id
 * @property int $sender_id
 * @property int $receiver_id
 * @property string $message
 * @property bool $is_read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $receiver
 * @property-read \App\Models\User $sender
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereReceiverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereSenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorMessage whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TutorMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Mark message as read.
     */
    public function markAsRead()
    {
        $this->is_read = true;
        $this->save();
    }
}
