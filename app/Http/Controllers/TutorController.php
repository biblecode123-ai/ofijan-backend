<?php

namespace App\Http\Controllers;

use App\Models\ShowcasedStudent;
use App\Models\TutorGrade;
use App\Models\TutorMessage;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TutorController extends Controller
{
    /**
     * Create or update tutor profile for a student.
     * Only existing students (role='student') can become tutors.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function createProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'bio' => 'nullable|string|max:1000',
            'is_tutor' => 'required|boolean',
            'grades' => 'required_if:is_tutor,true|array',
            'grades.*.grade_level' => 'required|integer|between:6,12',
            'grades.*.hourly_rate' => 'nullable|numeric|min:0',
            'grades.*.is_negotiable' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify the user is a student
        $user = User::find($request->student_id);
        if (!$user || $user->role()?->first()?->slug !== 'student') {
            return response()->json([
                'message' => 'Only students can become tutors'
            ], 422);
        }

        // Check if user already has a tutor profile
        $tutorProfile = TutorProfile::where('student_id', $request->student_id)->first();

        if (! $request->is_tutor) {
            // If user doesn't want to be a tutor, deactivate profile
            if ($tutorProfile) {
                $tutorProfile->deactivate();
                $tutorProfile->grades()->delete();
            }

            return response()->json(['message' => 'Tutor profile deactivated']);
        }

        // Create or update tutor profile
        if (! $tutorProfile) {
            $tutorProfile = TutorProfile::create([
                'student_id' => $request->student_id,
                'bio' => $request->bio,
                'status' => 'active',
            ]);
        } else {
            $tutorProfile->update([
                'bio' => $request->bio,
                'status' => 'active',
            ]);
        }

        // Delete existing grades and create new ones
        $tutorProfile->grades()->delete();

        foreach ($request->grades as $grade) {
            TutorGrade::create([
                'tutor_profile_id' => $tutorProfile->id,
                'grade_level' => $grade['grade_level'],
                'hourly_rate' => $grade['hourly_rate'],
                'is_negotiable' => $grade['is_negotiable'],
            ]);
        }

        return response()->json([
            'message' => 'Tutor profile created successfully',
            'tutor_profile' => $tutorProfile->load('grades'),
        ]);
    }

    /**
     * Get tutor profile for a student.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfile($studentId)
    {
        $tutorProfile = TutorProfile::where('student_id', $studentId)
            ->with('grades')
            ->first();

        if (! $tutorProfile) {
            return response()->json(['message' => 'Tutor profile not found'], 404);
        }

        return response()->json($tutorProfile);
    }

    /**
     * Get all active tutors.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTutors(Request $request)
    {
        $query = TutorProfile::where('status', 'active')
            ->with(['student:id,name,email', 'grades']);

        // Filter by grade level if provided
        if ($request->has('grade_level')) {
            $query->whereHas('grades', function ($q) use ($request) {
                $q->where('grade_level', $request->grade_level);
            });
        }

        $tutors = $query->paginate(10);

        return response()->json($tutors);
    }

    /**
     * Get tutor statistics for admin dashboard.
     * Returns total count of tutors and grouped by grade levels.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTutorStats(Request $request)
    {
        // Get total count of active tutors
        $totalTutors = TutorProfile::where('status', 'active')->count();

        // Get tutors grouped by grade level
        $tutorsByGrade = TutorGrade::select('grade_level')
            ->selectRaw('COUNT(DISTINCT tutor_profile_id) as tutor_count')
            ->groupBy('grade_level')
            ->orderBy('grade_level')
            ->get();

        // Get full tutor profiles grouped by grade
        $tutorsByGradeProfiles = [];
        foreach (range(6, 12) as $grade) {
            $tutorIds = TutorGrade::where('grade_level', $grade)
                ->pluck('tutor_profile_id')
                ->unique();
            
            $tutors = TutorProfile::where('status', 'active')
                ->whereIn('id', $tutorIds)
                ->with(['student:id,name,email', 'grades'])
                ->get();
            
            $tutorsByGradeProfiles[$grade] = $tutors;
        }

        return response()->json([
            'total_tutors' => $totalTutors,
            'tutors_by_grade' => $tutorsByGrade,
            'tutor_profiles_by_grade' => $tutorsByGradeProfiles,
        ]);
    }

    /**
     * Get showcased students (admin can manage, all can view).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getShowcasedStudents(Request $request)
    {
        $query = ShowcasedStudent::with(['student:id,name,email', 'tutorProfile.grades']);

        // Only show active showcases
        if (! $request->has('include_inactive')) {
            $query->where('status', 'active');
        }

        $showcases = $query->paginate(10);

        return response()->json($showcases);
    }

    /**
     * Create a showcased student (admin only).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function createShowcase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'profile_type' => 'required|in:competition,top-achiever',
            'tutor_profile_id' => 'nullable|exists:tutor_profiles,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $showcase = ShowcasedStudent::create($request->all());

        return response()->json([
            'message' => 'Showcase created successfully',
            'showcase' => $showcase->load(['student', 'tutorProfile']),
        ]);
    }

    /**
     * Update showcased student (admin only).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateShowcase(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'profile_type' => 'sometimes|in:competition,top-achiever',
            'tutor_profile_id' => 'nullable|exists:tutor_profiles,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'sometimes|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $showcase = ShowcasedStudent::findOrFail($id);
        $showcase->update($request->all());

        return response()->json([
            'message' => 'Showcase updated successfully',
            'showcase' => $showcase->load(['student', 'tutorProfile']),
        ]);
    }

    /**
     * Delete showcased student (admin only).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteShowcase($id)
    {
        $showcase = ShowcasedStudent::findOrFail($id);
        $showcase->delete();

        return response()->json(['message' => 'Showcase deleted successfully']);
    }

    /**
     * Send a message to a tutor.
     * Requires authentication - sender must be the logged-in user.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendMessage(Request $request)
    {
        // Verify user is authenticated
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'You must be logged in to send messages.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required|exists:users,id|different:sender_id',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Use authenticated user's ID - never trust sender_id from request
        $message = TutorMessage::create([
            'sender_id' => $user->id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return response()->json([
            'message' => 'Message sent successfully',
            'message_data' => $message->load(['sender', 'receiver']),
        ]);
    }

    /**
     * Get messages for a user.
     *
     * @param  int  $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMessages($userId)
    {
        $messages = TutorMessage::where('receiver_id', $userId)
            ->orWhere('sender_id', $userId)
            ->with(['sender:id,name,email', 'receiver:id,name,email'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($messages);
    }

    /**
     * Get current authenticated user's messages.
     * Secured endpoint - prevents IDOR vulnerability.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMyMessages(Request $request)
    {
        $user = $request->user();
        
        $messages = TutorMessage::where(function ($query) use ($user) {
            $query->where('receiver_id', $user->id)
                  ->orWhere('sender_id', $user->id);
        })
            ->with(['sender:id,name,email', 'receiver:id,name,email'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $messages,
            'message' => 'Your messages retrieved successfully'
        ]);
    }

    /**
     * Mark message as read.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function markMessageAsRead($id)
    {
        $message = TutorMessage::findOrFail($id);
        $message->markAsRead();

        return response()->json(['message' => 'Message marked as read']);
    }

    /**
     * Get tutor marketplace for visitors (public).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMarketplace(Request $request)
    {
        try {
            // Get active tutors with their grades
            $tutors = TutorProfile::where('status', 'active')
                ->with(['student:id,name', 'grades'])
                ->paginate(10);

            // Get active showcases
            $showcases = ShowcasedStudent::where('status', 'active')
                ->where(function ($query) {
                    $now = now()->toDateString();
                    $query->whereNull('start_date')
                        ->orWhere('start_date', '<=', $now);
                })
                ->where(function ($query) {
                    $now = now()->toDateString();
                    $query->whereNull('end_date')
                        ->orWhere('end_date', '>=', $now);
                })
                ->with(['student:id,name', 'tutorProfile.grades'])
                ->paginate(10);

            return response()->json([
                'success' => true,
                'tutors' => $tutors,
                'showcases' => $showcases,
                'message' => 'Tutor marketplace retrieved successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('TutorController getMarketplace error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving tutor marketplace'
            ], 500);
        }
    }
}
