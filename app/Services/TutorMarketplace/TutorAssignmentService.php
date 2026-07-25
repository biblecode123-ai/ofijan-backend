<?php

namespace App\Services\TutorMarketplace;

use App\Models\User;
use App\Models\TutorProfile;
use App\Models\TutorMarketplace\TutorRequest;
use App\Models\TutorMarketplace\TutorAssignment;
use App\Models\TutorMarketplace\TutorRecommendation;
use App\Notifications\TutorAssignedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TutorAssignmentService
{
    /**
     * Assign a tutor to a request.
     */
    public function assignTutor(
        TutorRequest $request,
        TutorProfile $tutor,
        User $admin,
        array $data
    ): TutorAssignment {
        return DB::transaction(function () use ($request, $tutor, $admin, $data) {
            // Create the assignment
            $assignment = TutorAssignment::create([
                'tutor_request_id' => $request->id,
                'tutor_profile_id' => $tutor->id,
                'assigned_by' => $admin->id,
                'agreed_hourly_rate' => $data['agreed_hourly_rate'] ?? $tutor->hourly_rate,
                'estimated_hours' => $data['estimated_hours'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'status' => 'active',
                'notes' => $data['notes'] ?? null,
            ]);

            // Update request status
            $request->update(['status' => 'assigned']);

            // Mark the recommendation as assigned
            TutorRecommendation::where('tutor_request_id', $request->id)
                ->where('tutor_profile_id', $tutor->id)
                ->update([
                    'is_assigned' => true,
                    'assigned_at' => now(),
                ]);

            // Update tutor stats
            $tutor->increment('total_sessions');

            Log::info('Tutor assigned to request', [
                'assignment_id' => $assignment->id,
                'tutor_profile_id' => $tutor->id,
                'request_id' => $request->id,
                'admin_id' => $admin->id,
            ]);

            // Send notification to the tutor
            if ($tutor->user) {
                try {
                    $tutor->user->notify(new TutorAssignedNotification($assignment, $admin));
                } catch (\Exception $e) {
                    Log::warning('Failed to send assignment notification: ' . $e->getMessage());
                }
            }

            return $assignment;
        });
    }

    /**
     * Reassign a tutor (cancel old assignment, create new one).
     */
    public function reassignTutor(
        TutorAssignment $oldAssignment,
        TutorProfile $newTutor,
        User $admin,
        array $data
    ): TutorAssignment {
        return DB::transaction(function () use ($oldAssignment, $newTutor, $admin, $data) {
            // Cancel old assignment
            $oldAssignment->update([
                'status' => 'reassigned',
                'cancelled_at' => now(),
                'cancelled_by' => $admin->id,
                'cancellation_reason' => $data['cancellation_reason'] ?? 'Reassigned to another tutor',
            ]);

            // Create new assignment linked to the old one
            $newAssignment = TutorAssignment::create([
                'tutor_request_id' => $oldAssignment->tutor_request_id,
                'tutor_profile_id' => $newTutor->id,
                'assigned_by' => $admin->id,
                'agreed_hourly_rate' => $data['agreed_hourly_rate'] ?? $newTutor->hourly_rate,
                'estimated_hours' => $data['estimated_hours'] ?? $oldAssignment->estimated_hours,
                'start_date' => $data['start_date'] ?? $oldAssignment->start_date,
                'status' => 'active',
                'notes' => $data['notes'] ?? null,
                'reassigned_from_id' => $oldAssignment->id,
            ]);

            // Mark the new recommendation as assigned
            TutorRecommendation::where('tutor_request_id', $oldAssignment->tutor_request_id)
                ->where('tutor_profile_id', $newTutor->id)
                ->update([
                    'is_assigned' => true,
                    'assigned_at' => now(),
                ]);

            Log::info('Tutor reassigned', [
                'old_assignment_id' => $oldAssignment->id,
                'new_assignment_id' => $newAssignment->id,
                'new_tutor_id' => $newTutor->id,
                'admin_id' => $admin->id,
            ]);

            return $newAssignment;
        });
    }

    /**
     * Cancel an assignment.
     */
    public function cancelAssignment(TutorAssignment $assignment, User $admin, string $reason): void
    {
        $assignment->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => $admin->id,
            'cancellation_reason' => $reason,
        ]);

        Log::info('Tutor assignment cancelled', [
            'assignment_id' => $assignment->id,
            'admin_id' => $admin->id,
            'reason' => $reason,
        ]);
    }

    /**
     * Complete an assignment.
     */
    public function completeAssignment(TutorAssignment $assignment): void
    {
        $assignment->update(['status' => 'completed']);

        $assignment->request()->update(['status' => 'completed']);

        Log::info('Tutor assignment completed', [
            'assignment_id' => $assignment->id,
        ]);
    }

    /**
     * Get all active assignments with relations.
     */
    public function getActiveAssignments()
    {
        return TutorAssignment::with([
            'request',
            'tutorProfile.user',
            'assigner',
        ])
            ->active()
            ->latest()
            ->paginate(15);
    }

    /**
     * Get all assignments for a specific tutor.
     */
    public function getTutorAssignments(TutorProfile $tutor)
    {
        return TutorAssignment::with(['request', 'assigner'])
            ->where('tutor_profile_id', $tutor->id)
            ->latest()
            ->paginate(15);
    }

    /**
     * Get assignment details with all relations.
     */
    public function getAssignmentDetails(TutorAssignment $assignment): TutorAssignment
    {
        return $assignment->load([
            'request',
            'tutorProfile.user',
            'tutorProfile.subjects',
            'tutorProfile.availability',
            'assigner',
            'sessions',
            'payments',
            'reassignedFrom',
        ]);
    }
}
