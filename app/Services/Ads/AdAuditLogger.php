<?php

namespace App\Services\Ads;

use App\Models\AdAuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Writes the ads audit log (approvals, payments, status changes, edits).
 * entity_type: advertiser|agreement|payment|campaign|creative|placement|legacy_ad
 */
class AdAuditLogger
{
    /** Fields never written to the audit log. */
    private const HIDDEN = ['updated_at', 'created_at', 'deleted_at'];

    public static function log(string $action, string $entityType, int $entityId, ?array $changes = null, ?string $reason = null): AdAuditLog
    {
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
