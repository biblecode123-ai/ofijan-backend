<?php

namespace App\Services\StudentManagement\Concerns;

use App\Models\StudentAdminAudit;
use App\Models\User;

trait RecordsStudentAudit
{
    /**
     * Write one administrative audit row for a student/assignment operation.
     */
    protected function audit(
        User $admin,
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?int $targetUserId = null,
        array $before = [],
        array $after = [],
        ?string $reason = null,
    ): StudentAdminAudit {
        return StudentAdminAudit::create([
            'admin_id' => $admin->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'target_user_id' => $targetUserId,
            'before' => $before ?: null,
            'after' => $after ?: null,
            'reason' => $reason,
            'ip_address' => app()->runningInConsole() ? null : request()?->ip(),
        ]);
    }
}
