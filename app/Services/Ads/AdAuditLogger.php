<?php

namespace App\Services\Ads;

use App\Models\AdAuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Writes the ads audit log (approvals, payments, status changes, edits).
 * entity_type: advertiser|agreement|payment|campaign|creative|placement|legacy_ad
 */
class AdAuditLogger
{
    /** Fields never written to the audit log. */
    private const HIDDEN = ['updated_at', 'created_at', 'deleted_at'];

    /** Whether ad_audit_logs exists; checked once per process. */
    private static ?bool $tableExists = null;

    private static function tableExists(): bool
    {
        if (self::$tableExists === null) {
            try {
                self::$tableExists = Schema::hasTable('ad_audit_logs');
            } catch (\Throwable $e) {
                self::$tableExists = false;
            }
            if (! self::$tableExists) {
                Log::error('ad_audit_logs table is missing: run `php artisan migrate`. Ads audit entries are skipped until then.');
            }
        }

        return self::$tableExists;
    }

    /** For tests: forget the cached table check. */
    public static function resetTableCheck(): void
    {
        self::$tableExists = null;
    }

    /**
     * Records an entry. Never throws: a missing ad_audit_logs table (the ads
     * migrations not run yet on a server) or a failed insert is reported and
     * the admin's action still succeeds, instead of failing it with a 500.
     */
    public static function log(string $action, string $entityType, int $entityId, ?array $changes = null, ?string $reason = null): ?AdAuditLog
    {
        if (! self::tableExists()) {
            return null;
        }
        try {
            $request = request();

            return AdAuditLog::create([
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'user_id' => auth()->id(),
                'changes' => $changes ?: null,
                'reason' => $reason !== null && trim($reason) !== '' ? $reason : null,
                'ip_address' => $request ? $request->ip() : null,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * {field: {from, to}} for the attributes changed by the last save.
     */
    public static function diff(Model $model, array $original): array
    {
        $changes = [];
        foreach ($model->getChanges() as $field => $to) {
            if (in_array($field, self::HIDDEN, true)) {
                continue;
            }
            $changes[$field] = ['from' => $original[$field] ?? null, 'to' => $to];
        }

        return $changes;
    }
}
