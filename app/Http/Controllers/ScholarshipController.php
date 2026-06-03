<?php

namespace App\Http\Controllers;

use App\Http\Resources\ScholarshipResource;
use App\Models\Scholarship;
use App\Models\ScholarshipImage;
use App\Models\StudentScholarshipPreference;
use App\Models\UserActivityLog;
use App\Services\ImageService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use App\Models\Milestone;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ScholarshipController extends Controller
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }
    /**
     * Display a listing of the resource.
     * 
     * IMPORTANT: By default, only active scholarships are returned.
     * Use ?include_inactive=true to include inactive scholarships.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
        public function index(Request $request)
    {
        $this->checkExpirations();
        try {
            $query = Scholarship::with(['scholarshipType', 'createdBy']);

            // Filter by active status - default to only active scholarships (breaking change)
            // Use ?include_inactive=true to include inactive scholarships
            $includeInactive = $request->boolean('include_inactive', false);
            if (! $includeInactive) {
                $query->where('is_active', true);
            }

            $perPage = $request->query('per_page', 10);
            $scholarships = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => ScholarshipResource::collection($scholarships),
                'message' => 'Scholarships retrieved successfully'
            ]);
        }
        catch (\Exception $e) {
            \Log::error('ScholarshipController index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving scholarships'
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return ScholarshipResource|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request): ScholarshipResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'application_link' => 'required|url',
            'scholarship_type_id' => 'nullable|exists:scholarship_types,id',
            'created_by' => 'required|exists:users,id',
            'country' => 'nullable|string|max:100',
            'target_countries' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'amount' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'status' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'education_level' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp,svg',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp,svg',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Create the scholarship
        $scholarshipData = $request->except(['images']);
        $scholarship = Scholarship::create($scholarshipData);

        // Update milestone progress if the creator is an encoder
        if ($scholarship->created_by) {
            Milestone::where('encoder_id', $scholarship->created_by)
                ->where('target_type', 'scholarships')
                ->where('status', 'active')
                ->whereDate('period_start', '<=', now())
                ->whereDate('period_end', '>=', now())
                ->increment('current_count');
        }

        // Handle multiple images
        if ($request->hasFile('images')) {
            $images = $request->file('images');
            foreach ($images as $index => $image) {
                if ($image instanceof \Illuminate\Http\UploadedFile) {
                    $path = $this->imageService->uploadScholarshipImage($image, $scholarship->id);
                    ScholarshipImage::create([
                        'scholarship_id' => $scholarship->id,
                        'image_url' => $path,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        // Load relationships for response
        $scholarship->load(['scholarshipType', 'createdBy', 'images']);

        // Log activity
        UserActivityLog::create([
            'user_id' => optional($request->user())->id ?? $request->created_by,
            'activity_type' => 'scholarship_creation',
            'description' => 'Created scholarship: ' . $scholarship->title,
            'reference_id' => $scholarship->id,
        ]);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return ScholarshipResource
     */
    public function show($id): ScholarshipResource
    {
        $this->checkExpirations();
        $scholarship = Scholarship::with(['scholarshipType', 'createdBy', 'images'])->findOrFail($id);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return ScholarshipResource|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): ScholarshipResource|\Illuminate\Http\JsonResponse
    {
        $scholarship = Scholarship::findOrFail($id);

        // Authorization: Only admin or the creator can update
        $user = $request->user();
        if (!$user || (!in_array($user->role, ['admin', 'encoder']) && $scholarship->created_by !== $user->id)) {
            return response()->json(['message' => 'Unauthorized to update this scholarship'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'deadline' => 'sometimes|required|date',
            'application_link' => 'sometimes|required|url',
            'scholarship_type_id' => 'sometimes|nullable|exists:scholarship_types,id',
            'created_by' => 'sometimes|required|exists:users,id',
            'country' => 'nullable|string|max:100',
            'target_countries' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'amount' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'status' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'education_level' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp,svg',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarship->update($request->all());

        return new ScholarshipResource($scholarship);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $scholarship = Scholarship::findOrFail($id);

        // Authorization: Only admin or the creator can delete
        $user = $request->user();
        if (!$user || (!in_array($user->role, ['admin', 'encoder']) && $scholarship->created_by !== $user->id)) {
            return response()->json(['message' => 'Unauthorized to delete this scholarship'], 403);
        }

        $scholarship->delete();

        return response()->json(['message' => 'Scholarship deleted successfully']);
    }

    /**
     * Get scholarships by type.
     *
     * @param  int  $typeId
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getByType($typeId): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $this->checkExpirations();
        $validator = Validator::make(['scholarship_type_id' => $typeId], [
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarships = Scholarship::where('scholarship_type_id', $typeId)
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'asc')
            ->paginate(10);

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships by creator.
     *
     * @param  int  $creatorId
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getByCreator($creatorId): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['created_by' => $creatorId], [
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarships = Scholarship::where('created_by', $creatorId)
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships with upcoming deadlines.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getUpcomingDeadlines(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'days' => 'nullable|integer|min:1|max:365',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $days = $request->get('days', 30);
        $deadline = now()->addDays($days);

        $scholarships = Scholarship::where('deadline', '>', now())
            ->where('deadline', '<=', $deadline)
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'asc')
            ->paginate(10);

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get expired scholarships.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getExpired(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $scholarships = Scholarship::where('deadline', '<=', now())
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'desc')
            ->paginate(10);

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Search scholarships by text.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function search(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarships = Scholarship::where('title', 'like', '%' . $request->input('query') . '%')
            ->orWhere('description', 'like', '%' . $request->input('query') . '%')
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'asc')
            ->paginate(10);

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarship statistics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStatistics(): \Illuminate\Http\JsonResponse
    {
        $totalScholarships = Scholarship::count();
        $expiredScholarships = Scholarship::where('deadline', '<=', now())->count();
        $upcomingDeadlines = Scholarship::where('deadline', '>', now())
            ->where('deadline', '<=', now()->addDays(30))
            ->count();

        $scholarshipsByType = Scholarship::select('scholarship_type_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['scholarshipType:id,type_name'])
            ->groupBy('scholarship_type_id')
            ->get();

        $scholarshipsByCreator = Scholarship::select('created_by')
            ->selectRaw('COUNT(*) as count')
            ->with(['createdBy:id,name'])
            ->groupBy('created_by')
            ->get();

        return response()->json([
            'total_scholarships' => $totalScholarships,
            'expired_scholarships' => $expiredScholarships,
            'upcoming_deadlines' => $upcomingDeadlines,
            'scholarships_by_type' => $scholarshipsByType,
            'scholarships_by_creator' => $scholarshipsByCreator,
        ]);
    }

    /**
     * Get featured scholarships.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getFeatured(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $limit = $request->get('limit', 10);

        $scholarships = Scholarship::where('deadline', '>', now())
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->paginate($limit);

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardOverview(): \Illuminate\Http\JsonResponse
    {
        $this->checkExpirations();
        $totalScholarships = Scholarship::count();
        $expiredScholarships = Scholarship::where('deadline', '<=', now())->count();
        $upcomingDeadlines = Scholarship::where('deadline', '>', now())
            ->where('deadline', '<=', now()->addDays(7))
            ->count();

        $recentScholarships = Scholarship::with(['scholarshipType', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $deadlineAlerts = Scholarship::where('deadline', '>', now())
            ->where('deadline', '<=', now()->addDays(7))
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'asc')
            ->get();

        return response()->json([
            'overview' => [
                'total_scholarships' => $totalScholarships,
                'expired_scholarships' => $expiredScholarships,
                'upcoming_deadlines' => $upcomingDeadlines,
            ],
            'recent_scholarships' => ScholarshipResource::collection($recentScholarships),
            'deadline_alerts' => ScholarshipResource::collection($deadlineAlerts),
        ]);
    }

    /**
     * Activate a scholarship.
     *
     * @param  int  $id
     * @return ScholarshipResource
     */
    public function activate($id): ScholarshipResource
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update(['is_active' => true]);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Deactivate a scholarship.
     *
     * @param  int  $id
     * @return ScholarshipResource
     */
    public function deactivate($id): ScholarshipResource
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update(['is_active' => false]);
        $scholarship->update(['status' => 'inactive']);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Send scholarhip via Telegram based on student preferences
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @param  TelegramService  $telegramService
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendViaTelegram(Request $request, $id, TelegramService $telegramService): \Illuminate\Http\JsonResponse
    {
        try {
            $scholarship = Scholarship::with('scholarshipType')->findOrFail($id);

            // Optional targeted audience or we default to matching preferences
            $userIds = $request->input('user_ids', []);

            $this->sendTelegramNotification($scholarship, $telegramService, $userIds);

            return response()->json([
                'success' => true,
                'message' => 'Scholarship broadcast to matching preference students initiated successfully'
            ]);
        }
        catch (\Exception $e) {
            Log::error('Scholarship Telegram send error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send Telegram notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Internal method to process and send the Telegram notification
     */
    private function sendTelegramNotification($scholarship, TelegramService $telegramService, $userIds = [])
    {
        // Find matching preferences
        $query = StudentScholarshipPreference::with('student')
            ->whereHas('student', function ($q) {
            // Must have linked telegram chat id
            $q->whereNotNull('telegram_chat_id');
        });

        // Filter by Scholarship Type if exists (matching the scholarship type)
        if ($scholarship->scholarship_type_id) {
            // Also include students who have NO strictly defined type (open to all)
            $query->where(function ($q) use ($scholarship) {
                $q->where('scholarship_type_id', $scholarship->scholarship_type_id)
                    ->orWhereNull('scholarship_type_id');
            });
        }

        // If amount exists on scholarship, filter out preferences wanting strictly MORE minimum amount than offered
        if ($scholarship->amount) {
            $query->where(function ($q) use ($scholarship) {
                $q->whereNull('preferred_amount_min')
                    ->orWhere('preferred_amount_min', '<=', $scholarship->amount);
            });
        }

        // If education_level exists on scholarship, match preferences
        if ($scholarship->education_level) {
            $query->where(function ($q) use ($scholarship) {
                $q->whereNull('preferred_education_level')
                    ->orWhere('preferred_education_level', $scholarship->education_level);
            });
        }

        $matchingPreferences = $query->get();
        // Use unique students to avoid sending duplicates if they have multiple matching rows
        $students = collect();
        foreach ($matchingPreferences as $preference) {
            if ($preference->student && !empty($preference->student->telegram_chat_id)) {
                $students->put($preference->student->id, $preference->student);
            }
        }

        // Only send specifically to these IDs if requested (manual broadcast subset)
        if (!empty($userIds)) {
            $students = collect($students->filter(function ($student) use ($userIds) {
                return in_array($student->id, $userIds);
            }));
        }

        // Build the message
        $applyLink = $scholarship->application_link ? "\n\n🔗 *Apply Here:* {$scholarship->application_link}" : "";
        $amountInfo = $scholarship->amount ? "\n💰 *Amount:* {$scholarship->currency} {$scholarship->amount}" : "";
        $deadlineInfo = $scholarship->deadline ? "\n⏰ *Deadline:* " . $scholarship->deadline->format('Y-m-d') : "";

        $baseMessage = "🎓 *New Matching Scholarship Alert!*\n\n" .
            "*{$scholarship->title}*\n" .
            "Type: " . ($scholarship->scholarshipType->type_name ?? 'General') .
            $amountInfo .
            $deadlineInfo .
            "\n\n📝 *Description:*\n{$scholarship->description}" .
            $applyLink;

        // Send messages
        $successCount = 0;
        $failCount = 0;

        foreach ($students as $user) {
            $personalizedMessage = "Hello {$user->name},\n\n" . $baseMessage;

            if ($telegramService->sendMessage($user->telegram_chat_id, $personalizedMessage)) {
                $successCount++;
            }
            else {
                $failCount++;
                Log::warning("Failed to send scholarship {$scholarship->id} to user {$user->id}");
            }
        }

        Log::info("Scholarship {$scholarship->id} broadcast completed. Success: {$successCount}, Failed: {$failCount}");
    }

    /**
     * Check for expired scholarships and update their status.
     */
    private function checkExpirations()
    {
        Scholarship::where('deadline', '<', now())
            ->where('is_active', true)
            ->update([
            'is_active' => false,
            'status' => 'expired'
        ]);
    }
}
