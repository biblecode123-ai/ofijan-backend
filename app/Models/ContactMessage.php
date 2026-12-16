<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A message sent from the public "Contact us" form.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $subject
 * @property string $message
 * @property int|null $user_id
 * @property string|null $ip_hash
 * @property string|null $user_agent
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $handled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class ContactMessage extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_HANDLED = 'handled';

    public const STATUSES = [self::STATUS_NEW, self::STATUS_HANDLED];

    public const MAX_PER_PAGE = 100;

    protected $table = 'contact_messages';

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'user_id',
        'ip_hash',
        'user_agent',
    ];

    /** The IP hash is only for abuse checks; admins never need to see it. */
    protected $hidden = ['ip_hash'];

    protected $attributes = [
        'status' => self::STATUS_NEW,
    ];

    protected $casts = [
        'user_id' => 'integer',
        'handled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function markHandled(): void
    {
        $this->status = self::STATUS_HANDLED;
        $this->handled_at = $this->handled_at ?? now();
        $this->save();
    }

    /**
     * Keyed hash of an IP address, so repeat senders can be spotted without
     * storing the address itself.
     */
    public static function hashIp(?string $ip): ?string
    {
        if ($ip === null || $ip === '') {
            return null;
        }

        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }

    public static function perPage($value, int $default = 20): int
    {
        $n = (int) ($value ?? $default);

        return max(1, min($n > 0 ? $n : $default, self::MAX_PER_PAGE));
    }
}
