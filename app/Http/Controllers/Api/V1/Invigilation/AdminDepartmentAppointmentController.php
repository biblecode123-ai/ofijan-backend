<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Models\DepartmentAppointment;
use App\Models\User;
use App\Services\Invigilation\InvigilationAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Admin: appoint Department Heads and Department Examination Committee members.
 *
 * Appointments sit on top of the existing teacher role — no duplicate accounts
 * and no change to role_id are involved.
 */
class AdminDepartmentAppointmentController extends BaseInvigilationController
{
    public function __construct(InvigilationAccess $access)
    {
        parent::__construct($access);
    }

    public function index(Request $request): JsonResponse
    {
        $validated = $this->validated($request, [
            'department_id' => ['nullable', 'integer'],
            'position' => ['nullable', 'in:department_head,exam_committee'],
            'include_inactive' => ['nullable', 'boolean'],
        ]);

        $query = DepartmentAppointment::query()
            ->with(['user:id,name,email', 'department:id,name,abbreviation'])
            ->orderByDesc('id');

        if (! empty($validated['department_id'])) {
            $query->where('department_id', $validated['department_id']);
        }
        if (! empty($validated['position'])) {
            $query->where('position', $validated['position']);
        }
        if (empty($validated['include_inactive'])) {
            $query->where('is_active', true);
        }

        return $this->successResponse($query->get()->map(fn (DepartmentAppointment $appointment) => [
            'id' => $appointment->id,
            'user' => [
                'id' => $appointment->user_id,
                'name' => $appointment->user?->name,
                'email' => $appointment->user?->email,
            ],
            'department' => [
                'id' => $appointment->department_id,
                'name' => $appointment->department?->name,
            ],
            'position' => $appointment->position,
            'is_active' => $appointment->is_active,
            'starts_at' => optional($appointment->starts_at)->toDateString(),
            'ends_at' => optional($appointment->ends_at)->toDateString(),
        ])->all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validated($request, [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'position' => ['required', 'in:department_head,exam_committee'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $user = User::find($validated['user_id']);

        if (! $user->hasAnyRole(['teacher', 'admin'])) {
            return $this->validationErrorResponse([
                'user_id' => 'Only staff accounts (teacher or admin) can hold a department appointment.',
            ]);
        }

        $appointment = DepartmentAppointment::updateOrCreate(
            [
                'user_id' => $user->id,
                'department_id' => $validated['department_id'],
                'position' => $validated['position'],
            ],
            [
                'appointed_by' => $request->user()->id,
                'is_active' => true,
                'starts_at' => $validated['starts_at'] ?? null,
                'ends_at' => $validated['ends_at'] ?? null,
            ],
        );

        return $this->successResponse([
            'id' => $appointment->id,
            'user_id' => $appointment->user_id,
            'department_id' => $appointment->department_id,
            'position' => $appointment->position,
        ], 'Appointment saved.', 201);
    }

    public function destroy(Request $request, int $appointmentId): JsonResponse
    {
        $appointment = DepartmentAppointment::find($appointmentId);

        if (! $appointment) {
            return $this->notFoundResponse('Appointment not found.');
        }

        // Deactivate instead of deleting so history keeps referencing it.
        $appointment->update(['is_active' => false]);

        return $this->successResponse(['id' => $appointment->id, 'is_active' => false], 'Appointment ended.');
    }
}
