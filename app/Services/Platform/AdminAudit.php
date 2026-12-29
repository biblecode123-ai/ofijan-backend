<?php

namespace App\Services\Platform;

use Illuminate\Support\Facades\DB;

/** Append-only record of sensitive admin actions. Never pass secrets to it. */
class AdminAudit
{
    public static function record(?int $userId, string $action, string $subject, array $before = [], array $after = [], ?string $ip = null): void
    {
        DB::table('admin_audit_logs')->insert([
            'user_id' => $userId,
            'action' => $action,
            'subject' => $subject,
            'before' => json_encode($before),
            'after' => json_encode($after),
            'ip_address' => $ip,
            'created_at' => now(),
        ]);
    }
}
