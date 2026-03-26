<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentScholarshipPreferenceResource;
use App\Models\StudentScholarshipPreference;
use App\Models\User;
use App\Models\ScholarshipType;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentScholarshipPreferenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $scholarshipPreferences = StudentScholarshipPreference::with(['student', 'scholarshipType'])->orderBy('created_at', 'desc')->get();
        return StudentScholarshipPreferenceResource::collection($scholarshipPreferences);
    }

    /**
     * Store a newly created resource in storage.
     * Only premium users can set scholarship preferences.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'scholarship_type_id' => 'nullable|exists:scholarship_types,id',
            'preferred_amount_min' => 'nullable|numeric|min:0',
            'preferred_amount_max' => 'nullable|numeric|min:0',
            'preferred_currency' => 'nullable|string|max:10',
            'preferred_deadline_range' => 'nullable|in:immediate,1_month,3_months,6_months,1_year,flexible',
            'preferred_location' => 'nullable|string|max:255',
            'preferred_study_field' => 'nullable|string|max:255',
            'preferred_education_level' => 'nullable|in:high_school,undergraduate,graduate,postgraduate,phd',
            'notification_preferences' => 'nullable|array',
            'application_reminder_enabled' => 'boolean',
            'deadline_alert_enabled' => 'boolean',
            'new_scholarship_alert_enabled' => 'boolean',
            'auto_apply_enabled' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validate that amount_max is greater than amount_min if both are provided
        if ($request->has('preferred_amount_min') && $request->has('preferred_amount_max')) {
            if ($request->preferred_amount_max < $request->preferred_amount_min) {
                return response()->json(['errors' => ['preferred_amount_max must be greater than preferred_amount_min']], 422);
            }
        }

        // Check if the user is a premium user
        $user = User::find($request->student_id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Premium check using the isPremium() method
        if (!$user->isPremium()) {
            return response()->json([
                'message' => 'Premium subscription required to set scholarship preferences',
                'requires_premium' => true,
                'reason' => 'Only premium users can access scholarship preference features'
            ], 403);
        }

        // Check if preference already exists for this student and scholarship type
        $existingPreference = StudentScholarshipPreference::where('student_id', $request->student_id)
            ->where('scholarship_type_id', $request->scholarship_type_id)
            ->first();

        if ($existingPreference) {
            return response()->json([
                'message' => 'Preference already exists for this student and scholarship type',
                'existing_preference' => new StudentScholarshipPreferenceResource($existingPreference)
            ], 422);
        }

        $scholarshipPreference = StudentScholarshipPreference::create($request->all());
        return new StudentScholarshipPreferenceResource($scholarshipPreference);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $scholarshipPreference = StudentScholarshipPreference::with(['student', 'scholarshipType'])->findOrFail($id);
        return new StudentScholarshipPreferenceResource($scholarshipPreference);
    }

    /**
     * Update the specified resource in storage.
     * Only premium users can update scholarship preferences.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'scholarship_type_id' => 'nullable|exists:scholarship_types,id',
            'preferred_amount_min' => 'nullable|numeric|min:0',
            'preferred_amount_max' => 'nullable|numeric|min:0',
            'preferred_currency' => 'nullable|string|max:10',
            'preferred_deadline_range' => 'nullable|in:immediate,1_month,3_months,6_months,1_year,flexible',
            'preferred_location' => 'nullable|string|max:255',
            'preferred_study_field' => 'nullable|string|max:255',
            'preferred_education_level' => 'nullable|in:high_school,undergraduate,graduate,postgraduate,phd',
            'notification_preferences' => 'nullable|array',
            'application_reminder_enabled' => 'boolean',
            'deadline_alert_enabled' => 'boolean',
            'new_scholarship_alert_enabled' => 'boolean',
            'auto_apply_enabled' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validate that amount_max is greater than amount_min if both are provided
        if ($request->has('preferred_amount_min') && $request->has('preferred_amount_max')) {
            if ($request->preferred_amount_max < $request->preferred_amount_min) {
                return response()->json(['errors' => ['preferred_amount_max must be greater than preferred_amount_min']], 422);
            }
        }

        $scholarshipPreference = StudentScholarshipPreference::with('student')->findOrFail($id);
        
        // Check if the user is a premium user
        $user = $scholarshipPreference->student;
        if (!$user || !$user->isPremium()) {
            return response()->json([
                'message' => 'Premium subscription required to update scholarship preferences',
                'requires_premium' => true,
                'reason' => 'Only premium users can access scholarship preference features'
            ], 403);
        }

        $scholarshipPreference->update($request->all());
        
        return new StudentScholarshipPreferenceResource($scholarshipPreference);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $scholarshipPreference = StudentScholarshipPreference::findOrFail($id);
        $scholarshipPreference->delete();

        return response()->json(['message' => 'Student scholarship preference deleted successfully']);
    }

    /**
     * Get preferences for a specific student.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\Response
     */
    public function getStudentPreferences($studentId)
    {
        $validator = Validator::make(['student_id' => $studentId], [
            'student_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarshipPreferences = StudentScholarshipPreference::where('student_id', $studentId)
            ->with(['student', 'scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentScholarshipPreferenceResource::collection($scholarshipPreferences);
    }

    /**
     * Get current authenticated user's preferences.
     * Secured endpoint - prevents IDOR vulnerability.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getMyPreferences(Request $request)
    {
        $user = $request->user();
        
        $scholarshipPreferences = StudentScholarshipPreference::where('student_id', $user->id)
            ->with(['scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => StudentScholarshipPreferenceResource::collection($scholarshipPreferences),
            'message' => 'Your scholarship preferences retrieved successfully'
        ]);
    }

    /**
     * Get preferences by scholarship type.
     *
     * @param  int  $typeId
     * @return \Illuminate\Http\Response
     */
    public function getByScholarshipType($typeId)
    {
        $validator = Validator::make(['scholarship_type_id' => $typeId], [
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarshipPreferences = StudentScholarshipPreference::where('scholarship_type_id', $typeId)
            ->with(['student', 'scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentScholarshipPreferenceResource::collection($scholarshipPreferences);
    }

    /**
     * Get preferences by education level.
     *
     * @param  string  $educationLevel
     * @return \Illuminate\Http\Response
     */
    public function getByEducationLevel($educationLevel)
    {
        $validator = Validator::make(['preferred_education_level' => $educationLevel], [
            'preferred_education_level' => 'required|in:high_school,undergraduate,graduate,postgraduate,phd',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarshipPreferences = StudentScholarshipPreference::where('preferred_education_level', $educationLevel)
            ->with(['student', 'scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentScholarshipPreferenceResource::collection($scholarshipPreferences);
    }

    /**
     * Get preferences by deadline range.
     *
     * @param  string  $deadlineRange
     * @return \Illuminate\Http\Response
     */
    public function getByDeadlineRange($deadlineRange)
    {
        $validator = Validator::make(['preferred_deadline_range' => $deadlineRange], [
            'preferred_deadline_range' => 'required|in:immediate,1_month,3_months,6_months,1_year,flexible',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarshipPreferences = StudentScholarshipPreference::where('preferred_deadline_range', $deadlineRange)
            ->with(['student', 'scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentScholarshipPreferenceResource::collection($scholarshipPreferences);
    }

    /**
     * Get preferences by amount range.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getByAmount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = StudentScholarshipPreference::with(['student', 'scholarshipType']);

        if ($request->has('min_amount')) {
            $query->where('preferred_amount_min', '>=', $request->min_amount);
        }

        if ($request->has('max_amount')) {
            $query->where('preferred_amount_max', '<=', $request->max_amount);
        }

        if ($request->has('currency')) {
            $query->where('preferred_currency', $request->currency);
        }

        $scholarshipPreferences = $query->orderBy('created_at', 'desc')->get();

        return StudentScholarshipPreferenceResource::collection($scholarshipPreferences);
    }

    /**
     * Get preference statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalPreferences = StudentScholarshipPreference::count();
        
        $preferencesByType = StudentScholarshipPreference::select('scholarship_type_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['scholarshipType:id,type_name'])
            ->groupBy('scholarship_type_id')
            ->get();

        $preferencesByEducationLevel = StudentScholarshipPreference::select('preferred_education_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_education_level')
            ->get();

        $preferencesByDeadlineRange = StudentScholarshipPreference::select('preferred_deadline_range')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_deadline_range')
            ->get();

        $preferencesByStudent = StudentScholarshipPreference::select('student_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['student:id,name'])
            ->groupBy('student_id')
            ->limit(10)
            ->get();

        $averageAmountMin = StudentScholarshipPreference::whereNotNull('preferred_amount_min')->avg('preferred_amount_min');
        $averageAmountMax = StudentScholarshipPreference::whereNotNull('preferred_amount_max')->avg('preferred_amount_max');

        $applicationReminderEnabled = StudentScholarshipPreference::where('application_reminder_enabled', true)->count();
        $deadlineAlertEnabled = StudentScholarshipPreference::where('deadline_alert_enabled', true)->count();
        $newScholarshipAlertEnabled = StudentScholarshipPreference::where('new_scholarship_alert_enabled', true)->count();
        $autoApplyEnabled = StudentScholarshipPreference::where('auto_apply_enabled', true)->count();

        return response()->json([
            'total_preferences' => $totalPreferences,
            'preferences_by_type' => $preferencesByType,
            'preferences_by_education_level' => $preferencesByEducationLevel,
            'preferences_by_deadline_range' => $preferencesByDeadlineRange,
            'top_students_by_preferences' => $preferencesByStudent,
            'average_preferences' => [
                'average_amount_min' => round($averageAmountMin, 2),
                'average_amount_max' => round($averageAmountMax, 2),
            ],
            'feature_usage' => [
                'application_reminder_enabled' => $applicationReminderEnabled,
                'deadline_alert_enabled' => $deadlineAlertEnabled,
                'new_scholarship_alert_enabled' => $newScholarshipAlertEnabled,
                'auto_apply_enabled' => $autoApplyEnabled,
            ],
        ]);
    }

    /**
     * Get student preference summary.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\Response
     */
    public function getStudentSummary($studentId)
    {
        $validator = Validator::make(['student_id' => $studentId], [
            'student_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $student = User::findOrFail($studentId);
        
        $totalPreferences = StudentScholarshipPreference::where('student_id', $studentId)->count();
        
        $preferencesByType = StudentScholarshipPreference::where('student_id', $studentId)
            ->select('scholarship_type_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['scholarshipType:id,type_name'])
            ->groupBy('scholarship_type_id')
            ->get();

        $preferencesByEducationLevel = StudentScholarshipPreference::where('student_id', $studentId)
            ->select('preferred_education_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_education_level')
            ->get();

        $recentPreferences = StudentScholarshipPreference::where('student_id', $studentId)
            ->with(['student', 'scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $featureUsage = StudentScholarshipPreference::where('student_id', $studentId)
            ->selectRaw('SUM(CASE WHEN application_reminder_enabled = 1 THEN 1 ELSE 0 END) as application_reminder_enabled')
            ->selectRaw('SUM(CASE WHEN deadline_alert_enabled = 1 THEN 1 ELSE 0 END) as deadline_alert_enabled')
            ->selectRaw('SUM(CASE WHEN new_scholarship_alert_enabled = 1 THEN 1 ELSE 0 END) as new_scholarship_alert_enabled')
            ->selectRaw('SUM(CASE WHEN auto_apply_enabled = 1 THEN 1 ELSE 0 END) as auto_apply_enabled')
            ->first();

        return response()->json([
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
            ],
            'summary' => [
                'total_preferences' => $totalPreferences,
                'preferences_by_type' => $preferencesByType,
                'preferences_by_education_level' => $preferencesByEducationLevel,
                'feature_usage' => [
                    'application_reminder_enabled' => $featureUsage->application_reminder_enabled ?? 0,
                    'deadline_alert_enabled' => $featureUsage->deadline_alert_enabled ?? 0,
                    'new_scholarship_alert_enabled' => $featureUsage->new_scholarship_alert_enabled ?? 0,
                    'auto_apply_enabled' => $featureUsage->auto_apply_enabled ?? 0,
                ],
            ],
            'recent_preferences' => StudentScholarshipPreferenceResource::collection($recentPreferences),
        ]);
    }

    /**
     * Get current authenticated user's preference summary.
     * Secured endpoint - prevents IDOR vulnerability.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getMySummary(Request $request)
    {
        $user = $request->user();
        
        $totalPreferences = StudentScholarshipPreference::where('student_id', $user->id)->count();
        
        $preferencesByType = StudentScholarshipPreference::where('student_id', $user->id)
            ->select('scholarship_type_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['scholarshipType:id,type_name'])
            ->groupBy('scholarship_type_id')
            ->get();

        $preferencesByEducationLevel = StudentScholarshipPreference::where('student_id', $user->id)
            ->select('preferred_education_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_education_level')
            ->get();

        $recentPreferences = StudentScholarshipPreference::where('student_id', $user->id)
            ->with(['scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $featureUsage = StudentScholarshipPreference::where('student_id', $user->id)
            ->selectRaw('SUM(CASE WHEN application_reminder_enabled = 1 THEN 1 ELSE 0 END) as application_reminder_enabled')
            ->selectRaw('SUM(CASE WHEN deadline_alert_enabled = 1 THEN 1 ELSE 0 END) as deadline_alert_enabled')
            ->selectRaw('SUM(CASE WHEN new_scholarship_alert_enabled = 1 THEN 1 ELSE 0 END) as new_scholarship_alert_enabled')
            ->selectRaw('SUM(CASE WHEN auto_apply_enabled = 1 THEN 1 ELSE 0 END) as auto_apply_enabled')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_preferences' => $totalPreferences,
                    'preferences_by_type' => $preferencesByType,
                    'preferences_by_education_level' => $preferencesByEducationLevel,
                    'feature_usage' => [
                        'application_reminder_enabled' => $featureUsage->application_reminder_enabled ?? 0,
                        'deadline_alert_enabled' => $featureUsage->deadline_alert_enabled ?? 0,
                        'new_scholarship_alert_enabled' => $featureUsage->new_scholarship_alert_enabled ?? 0,
                        'auto_apply_enabled' => $featureUsage->auto_apply_enabled ?? 0,
                    ],
                ],
                'recent_preferences' => StudentScholarshipPreferenceResource::collection($recentPreferences),
            ],
            'message' => 'Your scholarship preference summary retrieved successfully'
        ]);
    }

    /**
     * Search preferences.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarshipPreferences = StudentScholarshipPreference::whereHas('student', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->query . '%')
                    ->orWhere('email', 'like', '%' . $request->query . '%');
            })
            ->orWhereHas('scholarshipType', function ($query) use ($request) {
                $query->where('type_name', 'like', '%' . $request->query . '%');
            })
            ->orWhere('preferred_location', 'like', '%' . $request->query . '%')
            ->orWhere('preferred_study_field', 'like', '%' . $request->query . '%')
            ->with(['student', 'scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return StudentScholarshipPreferenceResource::collection($scholarshipPreferences);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalPreferences = StudentScholarshipPreference::count();
        $todayPreferences = StudentScholarshipPreference::whereDate('created_at', today())->count();
        
        $preferencesByType = StudentScholarshipPreference::select('scholarship_type_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['scholarshipType:id,type_name'])
            ->groupBy('scholarship_type_id')
            ->get();

        $preferencesByEducationLevel = StudentScholarshipPreference::select('preferred_education_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('preferred_education_level')
            ->get();

        $recentPreferences = StudentScholarshipPreference::with(['student', 'scholarshipType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $activeStudentsToday = StudentScholarshipPreference::whereDate('created_at', today())
            ->distinct('student_id')
            ->count();

        return response()->json([
            'overview' => [
                'total_preferences' => $totalPreferences,
                'today_preferences' => $todayPreferences,
                'active_students_today' => $activeStudentsToday,
            ],
            'preferences_by_type' => $preferencesByType,
            'preferences_by_education_level' => $preferencesByEducationLevel,
            'recent_preferences' => StudentScholarshipPreferenceResource::collection($recentPreferences),
        ]);
    }

    /**
     * Get matching scholarships for a student preference.
     *
     * @param  int  $preferenceId
     * @return \Illuminate\Http\Response
     */
    public function getMatchingScholarships($preferenceId)
    {
        $validator = Validator::make(['id' => $preferenceId], [
            'id' => 'required|exists:student_scholarship_preferences,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $preference = StudentScholarshipPreference::findOrFail($preferenceId);
        
        $query = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now());

        // Filter by scholarship type if specified
        if ($preference->scholarship_type_id) {
            $query->where('scholarship_type_id', $preference->scholarship_type_id);
        }

        // Filter by amount range if specified
        if ($preference->preferred_amount_min) {
            $query->where('amount', '>=', $preference->preferred_amount_min);
        }

        if ($preference->preferred_amount_max) {
            $query->where('amount', '<=', $preference->preferred_amount_max);
        }

        // Filter by currency if specified
        if ($preference->preferred_currency) {
            $query->where('currency', $preference->preferred_currency);
        }

        // Filter by location if specified
        if ($preference->preferred_location) {
            $query->where('benefits', 'like', '%' . $preference->preferred_location . '%');
        }

        $matchingScholarships = $query->orderBy('application_deadline', 'asc')
            ->limit(20)
            ->get();

        return response()->json([
            'preference_id' => $preferenceId,
            'preference_summary' => [
                'scholarship_type' => $preference->scholarshipType->type_name ?? 'Any',
                'amount_range' => ($preference->preferred_amount_min ?? 'Any') . ' - ' . ($preference->preferred_amount_max ?? 'Any'),
                'currency' => $preference->preferred_currency ?? 'Any',
                'location' => $preference->preferred_location ?? 'Any',
                'education_level' => $preference->preferred_education_level ?? 'Any',
            ],
            'matching_scholarships' => $matchingScholarships,
            'match_count' => $matchingScholarships->count(),
        ]);
    }
}
