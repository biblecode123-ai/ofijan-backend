<?php

namespace App\Services\TutorMarketplace;

use App\Models\User;
use App\Models\TutorProfile;
use App\Models\TutorMarketplace\TutorApplication;
use App\Models\TutorMarketplace\TutorAvailability;
use App\Models\TutorMarketplace\TutorSubject;
use App\Models\TutorMarketplace\TutorDocument;
use App\Notifications\TutorApplicationApprovedNotification;
use App\Notifications\TutorApplicationRejectedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TutorApplicationService
{
    /**
     * Check if a user already has a pending or approved application.
     */
    public function findExistingApplication(User $user): ?TutorApplication
    {
        return TutorApplication::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();
    }

    /**
     * Check if user already has an active tutor profile.
     */
    public function hasActiveProfile(User $user): bool
    {
        return TutorProfile::where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Submit a new tutor application.
     */
    public function submitApplication(User $user, array $data): TutorApplication
    {
        return DB::transaction(function () use ($user, $data) {
            $application = TutorApplication::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'full_name' => $data['full_name'] ?? $user->name,
                'phone' => $data['phone'] ?? $user->phone_number,
                'email' => $data['email'] ?? $user->email,
                'gender' => $data['gender'] ?? null,
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'university' => $data['university'] ?? null,
                'education_level' => $data['education_level'] ?? null,
                'field_of_study' => $data['field_of_study'] ?? null,
                'graduation_year' => $data['graduation_year'] ?? null,
                'subjects' => $data['subjects'] ?? null,
                'grade_levels' => $data['grade_levels'] ?? null,
                'teaching_mode' => $data['teaching_mode'] ?? 'physical',
                'gps_latitude' => $data['gps_latitude'] ?? null,
                'gps_longitude' => $data['gps_longitude'] ?? null,
                'country' => $data['country'] ?? null,
                'region' => $data['region'] ?? null,
                'city' => $data['city'] ?? null,
                'area' => $data['area'] ?? null,
                'travel_radius_km' => $data['travel_radius_km'] ?? null,
                'availability' => $data['availability'] ?? null,
                'hourly_rate' => $data['hourly_rate'] ?? null,
                'currency' => $data['currency'] ?? 'ETB',
                'min_session_duration_minutes' => $data['min_session_duration_minutes'] ?? 60,
            ]);

            Log::info('New tutor application submitted', [
                'user_id' => $user->id,
                'application_id' => $application->id,
            ]);

            return $application;
        });
    }

    /**
     * Approve a tutor application and create/update the tutor profile.
     */
    public function approveApplication(TutorApplication $application, User $admin, ?string $notes = null): TutorProfile
    {
        return DB::transaction(function () use ($application, $admin, $notes) {
            $application->update([
                'status' => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'admin_notes' => $notes,
            ]);

            // Create or update tutor profile from application data
            $profile = TutorProfile::updateOrCreate(
                ['user_id' => $application->user_id],
                [
                    'user_id' => $application->user_id,
                    'bio' => $application->full_name . ' - Tutor',
                    'status' => 'active',
                    'phone' => $application->phone,
                    'date_of_birth' => $application->date_of_birth,
                    'gender' => $application->gender,
                    'university' => $application->university,
                    'education_level' => $application->education_level,
                    'field_of_study' => $application->field_of_study,
                    'graduation_year' => $application->graduation_year,
                    'teaching_mode' => $application->teaching_mode,
                    'gps_latitude' => $application->gps_latitude,
                    'gps_longitude' => $application->gps_longitude,
                    'country' => $application->country,
                    'region' => $application->region,
                    'city' => $application->city,
                    'area' => $application->area,
                    'travel_radius_km' => $application->travel_radius_km,
                    'hourly_rate' => $application->hourly_rate,
                    'currency' => $application->currency,
                    'min_session_duration_minutes' => $application->min_session_duration_minutes,
                    'tutor_application_id' => $application->id,
                ]
            );

            // Sync subjects
            if ($application->subjects) {
                TutorSubject::where('tutor_profile_id', $profile->id)->delete();
                foreach ((array) $application->subjects as $subject) {
                    TutorSubject::create([
                        'tutor_profile_id' => $profile->id,
                        'subject_name' => is_string($subject) ? $subject : ($subject['name'] ?? ''),
                        'grade_levels' => $application->grade_levels,
                        // Persist the region the tutor selected so the marketplace
                        // can filter "Nearby tutors" by region and surface
                        // regional subjects on profile cards.
                        'region' => $application->region,
                        'is_active' => true,
                    ]);
                }
            }

            // Sync availability
            if ($application->availability) {
                TutorAvailability::where('tutor_profile_id', $profile->id)->delete();
                foreach ((array) $application->availability as $slot) {
                    TutorAvailability::create([
                        'tutor_profile_id' => $profile->id,
                        'day' => $slot['day'] ?? 'monday',
                        'start_time' => $slot['start_time'] ?? '09:00',
                        'end_time' => $slot['end_time'] ?? '17:00',
                        'is_active' => true,
                    ]);
                }
            }

            Log::info('Tutor application approved', [
                'application_id' => $application->id,
                'profile_id' => $profile->id,
                'admin_id' => $admin->id,
            ]);

            // Send notification to the applicant
            try {
                $application->user->notify(new TutorApplicationApprovedNotification($application, $admin));
            } catch (\Exception $e) {
                Log::warning('Failed to send approval notification: ' . $e->getMessage());
            }

            return $profile;
        });
    }

    /**
     * Reject a tutor application.
     */
    public function rejectApplication(TutorApplication $application, User $admin, string $reason): void
    {
        $application->update([
            'status' => 'rejected',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'admin_notes' => $reason,
        ]);

        Log::info('Tutor application rejected', [
            'application_id' => $application->id,
            'admin_id' => $admin->id,
            'reason' => $reason,
        ]);

        // Send notification to the applicant
        try {
            $application->user->notify(new TutorApplicationRejectedNotification($application, $admin, $reason));
        } catch (\Exception $e) {
            Log::warning('Failed to send rejection notification: ' . $e->getMessage());
        }
    }

    /**
     * Get pending applications with eager loading.
     */
    public function getPendingApplications()
    {
        return TutorApplication::with(['user', 'reviewer'])
            ->pending()
            ->latest()
            ->paginate(15);
    }

    /**
     * Get all applications with optional status filter.
     */
    public function getAllApplications(?string $status = null)
    {
        $query = TutorApplication::with(['user', 'reviewer']);

        if ($status && in_array($status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(15);
    }
}
