<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\DepartmentTelegramSetting;
use Illuminate\Console\Command;

/**
 * Set up or change a department's daily Telegram quiz from the command line
 * (useful while the admin CMS is not hosted).
 *
 * Examples:
 *   php artisan telegram:department --list
 *   php artisan telegram:department 1 --chat=-1004376768315 --time=08:00 --count=5
 *   php artisan telegram:department 1 --disable
 */
class ConfigureDepartmentTelegram extends Command
{
    protected $signature = 'telegram:department
        {department? : Department ID}
        {--chat= : Telegram group/channel chat ID (e.g. -100123...) or @handle}
        {--time= : Daily send time, HH:MM (24h)}
        {--count= : Questions per day (1-20)}
        {--timezone= : Timezone (default Africa/Addis_Ababa)}
        {--enable : Turn the daily quiz on}
        {--disable : Turn the daily quiz off}
        {--list : List all configured departments}';

    protected $description = 'Configure a department\'s daily Telegram quiz (chat, time, questions per day)';

    public function handle(): int
    {
        if ($this->option('list') || ! $this->argument('department')) {
            $rows = DepartmentTelegramSetting::with('department')->orderBy('department_id')->get()->map(fn ($s) => [
                $s->department_id,
                $s->department->name ?? '?',
                $s->chat_id,
                $s->send_time ? substr($s->send_time, 0, 5) : '(any time)',
                $s->questions_per_day,
                $s->timezone,
                ($s->enabled && $s->daily_quiz_enabled) ? 'on' : 'off',
                optional($s->last_successful_sent_at)->toDateTimeString() ?? '-',
            ]);
            $this->table(['Dept ID', 'Name', 'Chat ID', 'Time', 'Per day', 'Timezone', 'Daily quiz', 'Last sent'], $rows);

            return self::SUCCESS;
        }

        $department = Department::find($this->argument('department'));
        if (! $department) {
            $this->error('Department not found.');

            return self::FAILURE;
        }

        $setting = DepartmentTelegramSetting::firstOrNew(['department_id' => $department->id]);

        if ($this->option('chat') !== null) {
            $setting->chat_id = trim((string) $this->option('chat'));
        }
        if ($this->option('time') !== null) {
            if (! preg_match('/^([01]?\d|2[0-3]):([0-5]\d)$/', (string) $this->option('time'), $m)) {
                $this->error('--time must be HH:MM (24h), e.g. 08:00');

                return self::FAILURE;
            }
            $setting->send_time = sprintf('%02d:%02d:00', $m[1], $m[2]);
        }
        if ($this->option('count') !== null) {
            $setting->questions_per_day = max(1, min(20, (int) $this->option('count')));
        }
        if ($this->option('timezone') !== null) {
            try {
                new \DateTimeZone((string) $this->option('timezone'));
            } catch (\Throwable $e) {
                $this->error('Unknown timezone.');

                return self::FAILURE;
            }
            $setting->timezone = (string) $this->option('timezone');
        }
        if ($this->option('enable')) {
            $setting->enabled = true;
            $setting->daily_quiz_enabled = true;
        }
        if ($this->option('disable')) {
            $setting->daily_quiz_enabled = false;
        }

        if (! $setting->exists) {
            $setting->questions_per_day ??= 5;
            $setting->timezone ??= 'Africa/Addis_Ababa';
            $setting->enabled ??= true;
            $setting->daily_quiz_enabled ??= true;
        }

        if (! trim((string) $setting->chat_id)) {
            $this->error('A chat ID is required: --chat=-100...');

            return self::FAILURE;
        }

        $setting->save();
        $this->info("Saved: {$department->name} → chat {$setting->chat_id}, "
            .($setting->send_time ? substr($setting->send_time, 0, 5) : 'any time').", "
            ."{$setting->questions_per_day}/day, {$setting->timezone}, "
            .(($setting->enabled && $setting->daily_quiz_enabled) ? 'ON' : 'OFF'));

        return self::SUCCESS;
    }
}
