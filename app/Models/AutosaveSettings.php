<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\AutosaveSettings
 *
 * @property int $id
 * @property string $scope
 * @property int|null $scope_id
 * @property bool $time_based_enabled
 * @property int $time_interval_seconds
 * @property bool $answer_count_enabled
 * @property int $answer_count_threshold
 * @property int $max_batch_size
 * @property int $max_concurrent_requests
 * @property int $min_sync_interval_seconds
 * @property int $retry_max_attempts
 * @property int $retry_initial_delay_ms
 * @property int $retry_max_delay_ms
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings query()
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereScope($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereScopeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereTimeBasedEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereTimeIntervalSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereAnswerCountEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereAnswerCountThreshold($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereMaxBatchSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereMaxConcurrentRequests($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereMinSyncIntervalSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereRetryMaxAttempts($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereRetryInitialDelayMs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereRetryMaxDelayMs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AutosaveSettings whereActive($value)
 * @mixin \Eloquent
 */
class AutosaveSettings extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'scope',
        'scope_id',
        'time_based_enabled',
        'time_interval_seconds',
        'answer_count_enabled',
        'answer_count_threshold',
        'max_batch_size',
        'max_concurrent_requests',
        'min_sync_interval_seconds',
        'retry_max_attempts',
        'retry_initial_delay_ms',
        'retry_max_delay_ms',
        'local_essay_debounce_seconds',
        'offline_recovery_enabled',
        'active',
    ];

    protected $casts = [
        'time_based_enabled' => 'boolean',
        'answer_count_enabled' => 'boolean',
        'offline_recovery_enabled' => 'boolean',
        'local_essay_debounce_seconds' => 'integer',
        'active' => 'boolean',
    ];

    /**
     * Get default global settings with safe defaults.
     *
     * @return array
     */
    public static function getDefaultSettings(): array
    {
        return [
            'time_based_enabled' => true,
            'time_interval_seconds' => 30, // 30 seconds default
            'answer_count_enabled' => true,
            'answer_count_threshold' => 5,
            'max_batch_size' => 50,
            'max_concurrent_requests' => 1,
            'min_sync_interval_seconds' => 30,
            'retry_max_attempts' => 5,
            'retry_initial_delay_ms' => 1000,
            'retry_max_delay_ms' => 30000,
            'local_essay_debounce_seconds' => 3,
            'offline_recovery_enabled' => true,
            'active' => true,
        ];
    }

    /**
     * Get active settings for a specific scope.
     * Falls back to global settings if no exam-specific settings exist.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @return self|null
     */
    public static function getActiveSettings(string $scope = 'global', ?int $scopeId = null): ?self
    {
        $settings = self::where('scope', $scope)
            ->where('scope_id', $scopeId)
            ->where('active', true)
            ->first();

        // If no exam-specific settings, fall back to global
        if (!$settings && $scope !== 'global') {
            $settings = self::where('scope', 'global')
                ->where('scope_id', null)
                ->where('active', true)
                ->first();
        }

        return $settings;
    }

    /**
     * Convert to public array for API response.
     *
     * @return array
     */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'scope' => $this->scope,
            'scope_id' => $this->scope_id,
            'time_based_enabled' => $this->time_based_enabled,
            'time_interval_seconds' => $this->time_interval_seconds,
            'answer_count_enabled' => $this->answer_count_enabled,
            'answer_count_threshold' => $this->answer_count_threshold,
            'max_batch_size' => $this->max_batch_size,
            'max_concurrent_requests' => $this->max_concurrent_requests,
            'min_sync_interval_seconds' => $this->min_sync_interval_seconds,
            'retry_max_attempts' => $this->retry_max_attempts,
            'retry_initial_delay_ms' => $this->retry_initial_delay_ms,
            'retry_max_delay_ms' => $this->retry_max_delay_ms,
            'local_essay_debounce_seconds' => $this->local_essay_debounce_seconds ?? 3,
            'offline_recovery_enabled' => $this->offline_recovery_enabled ?? true,
            'active' => $this->active,
        ];
    }

    /**
     * Validate settings values.
     *
     * @param array $data
     * @return array
     */
    public static function validate(array $data): array
    {
        $errors = [];

        if (isset($data['time_interval_seconds'])) {
            if ($data['time_interval_seconds'] < 5 || $data['time_interval_seconds'] > 3600) {
                $errors['time_interval_seconds'] = 'Time interval must be between 30 and 3600 seconds.';
            }
        }

        if (isset($data['answer_count_threshold'])) {
            if ($data['answer_count_threshold'] < 1 || $data['answer_count_threshold'] > 100) {
                $errors['answer_count_threshold'] = 'Answer count threshold must be between 1 and 100.';
            }
        }

        if (isset($data['max_batch_size'])) {
            if ($data['max_batch_size'] < 1 || $data['max_batch_size'] > 200) {
                $errors['max_batch_size'] = 'Max batch size must be between 1 and 200.';
            }
        }

        if (isset($data['max_concurrent_requests'])) {
            if ($data['max_concurrent_requests'] < 1 || $data['max_concurrent_requests'] > 5) {
                $errors['max_concurrent_requests'] = 'Max concurrent requests must be between 1 and 5.';
            }
        }

        if (isset($data['min_sync_interval_seconds'])) {
            if ($data['min_sync_interval_seconds'] < 10 || $data['min_sync_interval_seconds'] > 300) {
                $errors['min_sync_interval_seconds'] = 'Min sync interval must be between 10 and 300 seconds.';
            }
        }

        if (isset($data['local_essay_debounce_seconds'])) {
            if ($data['local_essay_debounce_seconds'] < 1 || $data['local_essay_debounce_seconds'] > 30) {
                $errors['local_essay_debounce_seconds'] = 'Local essay debounce must be between 1 and 30 seconds.';
            }
        }

        return $errors;
    }
}
