<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
