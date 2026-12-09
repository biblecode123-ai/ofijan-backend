<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Models\DepartmentAppointment;
use App\Models\InvigilatorAssignment;
use App\Services\Invigilation\InvigilationAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Lets the client render the right navigation without hardcoding role checks.
 * Authorization is still enforced by each endpoint server-side.
 */
class InvigilationContextController extends BaseInvigilationController
{
    public function __construct(InvigilationAccess $access)
    {
        parent::__construct($access);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        $appointments = DepartmentAppointment::query()
            ->effective()
            ->where('user_id', $user->id)
            ->with('department:id,name,abbreviation')
            ->get();

        return $this->successResponse([
            'is_admin' => $this->access->isAdmin($user),
            'is_department_head' => $appointments->contains('position', DepartmentAppointment::POSITION_HEAD),
            'is_committee_member' => $appointments->contains('position', DepartmentAppointment::POSITION_COMMITTEE),
            'is_invigilator' => InvigilatorAssignment::query()
                ->active()
                ->where('invigilator_id', $user->id)
                ->exists(),
            'appointments' => $appointments->map(fn (DepartmentAppointment $appointment) => [
                'department_id' => $appointment->department_id,
                'department' => $appointment->department?->name,
                'position' => $appointment->position,
            ])->all(),
        ]);
    }
}
