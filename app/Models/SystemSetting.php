<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\SystemSetting
 *
 * @property int $id
 * @property string $setting_key
 * @property string|null $setting_value
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereSettingKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereSettingValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SystemSetting whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_value',
        'description',
    ];

    /**
     * Get a setting value by key.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        // The console kernel resolves services that read settings while
        // handling ANY artisan command — including the very first
        // `artisan migrate` on a fresh database, before this table exists.
        // Fall back to the caller's default there (connection failures still
        // throw as usual — only a missing table is tolerated).
        if (! \Illuminate\Support\Facades\Schema::hasTable('system_settings')) {
            return $default;
        }

        $setting = self::where('setting_key', $key)->first();

        return $setting ? $setting->setting_value : $default;
    }

    /**
     * Set a setting value.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return void
     */
    public static function set($key, $value)
    {
        self::updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => $value]
        );
    }

    /**
     * Whether the payment provider/checkout flow is enabled.
     *
     * This setting controls payment availability only. It must never grant
     * Premium entitlements or remove Free-user access limits.
     */
    public static function paymentsEnabled(): bool
    {
        return filter_var(self::get('payments_enabled', true), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get guest question limit.
     *
     * @return int
     */
    public static function getGuestQuestionLimit()
    {
        return (int) self::get('guest_question_limit', 5);
    }

    /**
     * Get non-premium question limit.
     *
     * @return int
     */
    public static function getNonPremiumQuestionLimit()
    {
        return (int) self::get('non_premium_question_limit', 10);
    }

    /**
     * Get guest exam limit per day.
     *
     * @return int
     */
    public static function getGuestExamLimitPerDay()
    {
        return (int) self::get('guest_exam_limit_per_day', 3);
    }

    /**
     * Get non-premium exam limit per day.
     *
     * @return int
     */
    public static function getNonPremiumExamLimitPerDay()
    {
        return (int) self::get('non_premium_exam_limit_per_day', 5);
    }
}
