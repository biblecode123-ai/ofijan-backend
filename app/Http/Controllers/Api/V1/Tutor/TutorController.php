<?php

namespace App\Http\Controllers\Api\V1\Tutor;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\ShowcasedStudent;
use App\Models\TutorGrade;
use App\Models\TutorMessage;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TutorController extends BaseController
{
    public function createProfile(Request $request): JsonResponse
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
            return $this->validationErrorResponse($validator->errors());
        }

        $user = User::find($request->student_id);
        if (!$user || $user->role()?->first()?->slug !== 'student') {
            return $this->errorResponse('Only students can become tutors', 422);
        }

        $tutorProfile = TutorProfile::where('student_id', $request->student_id)->first();

        if (! $request->is_tutor) {
            if ($tutorProfile) {
                $tutorProfile->deactivate();
                $tutorProfile->grades()->delete();
            }

            return $this->successResponse(null, 'Tutor profile deactivated');
        }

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

        $tutorProfile->grades()->delete();

        foreach ($request->grades as $grade) {
            TutorGrade::create([
                'tutor_profile_id' => $tutorProfile->id,
                'grade_level' => $grade['grade_level'],
                'hourly_rate' => $grade['hourly_rate'],
                'is_negotiable' => $grade['is_negotiable'],
            ]);
        }

        return $this->createdResponse($tutorProfile->load('grades'), 'Tutor profile created successfully');
    }

    public function getProfile($studentId): JsonResponse
    {
        $tutorProfile = TutorProfile::where('student_id', $studentId)
            ->with('grades')
            ->first();

        if (! $tutorProfile) {
            return $this->notFoundResponse('Tutor profile not found');
        }

        return $this->successResponse($tutorProfile);
    }

    public function getTutors(Request $request): JsonResponse
    {
        $query = TutorProfile::where('status', 'active')
            ->with(['student:id,name,email', 'grades']);

        if ($request->has('grade_level')) {
            $query->whereHas('grades', function ($q) use ($request) {
                $q->where('grade_level', $request->grade_level);
            });
        }

        $tutors = $query->paginate(10);

        return $this->paginatedResponse($tutors);
    }

    public function getTutorStats(Request $request): JsonResponse
    {
        $totalTutors = TutorProfile::where('status', 'active')->count();

        $tutorsByGrade = TutorGrade::select('grade_level')
            ->selectRaw('COUNT(DISTINCT tutor_profile_id) as tutor_count')
            ->groupBy('grade_level')
            ->orderBy('grade_level')
            ->get();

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

        return $this->successResponse([
            'total_tutors' => $totalTutors,
            'tutors_by_grade' => $tutorsByGrade,
            'tutor_profiles_by_grade' => $tutorsByGradeProfiles,
        ]);
    }

    public function getShowcasedStudents(Request $request): JsonResponse
    {
        $query = ShowcasedStudent::with(['student:id,name,email', 'tutorProfile.grades']);

        if (! $request->has('include_inactive')) {
            $query->where('status', 'active');
        }

        $showcases = $query->paginate(10);

        return $this->paginatedResponse($showcases);
    }

    public function createShowcase(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'profile_type' => 'required|in:competition,top-achiever',
            'tutor_profile_id' => 'nullable|exists:tutor_profiles,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $showcase = ShowcasedStudent::create($request->all());

        return $this->createdResponse($showcase->load(['student', 'tutorProfile']), 'Showcase created successfully');
    }

    public function updateShowcase(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'profile_type' => 'sometimes|in:competition,top-achiever',
            'tutor_profile_id' => 'nullable|exists:tutor_profiles,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'sometimes|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $showcase = ShowcasedStudent::findOrFail($id);
        $showcase->update($request->all());

        return $this->successResponse($showcase->load(['student', 'tutorProfile']), 'Showcase updated successfully');
    }

    public function deleteShowcase($id): JsonResponse
    {
        $showcase = ShowcasedStudent::findOrFail($id);
        $showcase->delete();

        return $this->noContentResponse('Showcase deleted successfully');
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return $this->unauthorizedResponse('You must be logged in to send messages.');
        }

        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required|exists:users,id|different:sender_id',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $message = TutorMessage::create([
            'sender_id' => $user->id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return $this->createdResponse($message->load(['sender', 'receiver']), 'Message sent successfully');
    }

    public function getMessages($userId): JsonResponse
    {
        $messages = TutorMessage::where('receiver_id', $userId)
            ->orWhere('sender_id', $userId)
            ->with(['sender:id,name,email', 'receiver:id,name,email'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($messages);
    }

    public function getMyMessages(Request $request): JsonResponse
    {
        $user = $request->user();

        $messages = TutorMessage::where(function ($query) use ($user) {
            $query->where('receiver_id', $user->id)
                  ->orWhere('sender_id', $user->id);
        })
            ->with(['sender:id,name,email', 'receiver:id,name,email'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($messages, 'Your messages retrieved successfully');
    }

    public function markMessageAsRead($id): JsonResponse
    {
        $message = TutorMessage::findOrFail($id);
        $message->markAsRead();

        return $this->successResponse(null, 'Message marked as read');
    }

    public function getMarketplace(Request $request): JsonResponse
    {
        try {
            $tutors = TutorProfile::where('status', 'active')
                ->with(['student:id,name', 'grades'])
                ->paginate(10);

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

            return $this->successResponse([
                'tutors' => $tutors,
                'showcases' => $showcases,
            ], 'Tutor marketplace retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Error retrieving tutor marketplace', $e);
        }
    }
}
