<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\PaymentAccount
 *
 * @property int $id
 * @property string $name
 * @property string $account_number
 * @property string $bank_name
 * @property string $account_type
 * @property string|null $qr_code
 * @property string|null $instructions
 * @property bool $is_active
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount active()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereAccountNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereAccountType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereBankName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereInstructions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentAccount whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class PaymentAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'account_number',
        'account_holder_name',
        'bank_name',
        'account_type',
        'qr_code',
        'instructions',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope to get only active payment accounts.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    /**
     * Check if this payment account is active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }
}
