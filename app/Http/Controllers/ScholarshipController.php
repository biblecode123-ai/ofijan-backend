<?php

namespace App\Http\Controllers;

use App\Http\Resources\ScholarshipResource;
use App\Models\Scholarship;
use App\Models\ScholarshipImage;
use App\Models\StudentActivityLog;
use App\Services\ImageService;
use Illuminate\Http\Request;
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
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $query = Scholarship::with(['scholarshipType', 'createdBy']);
            
            // Filter by active status - default to only active scholarships (breaking change)
            // Use ?include_inactive=true to include inactive scholarships
            $includeInactive = $request->boolean('include_inactive', false);
            if (!$includeInactive) {
                $query->where('is_active', true);
            }
            
            $scholarships = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => ScholarshipResource::collection($scholarships),
                'message' => 'Scholarships retrieved successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('ScholarshipController index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving scholarships'
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
            'funding_type' => 'nullable|in:fully_funded,partially_funded,paid',
            'is_active' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp,svg',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Create the scholarship
        $scholarshipData = $request->except(['images']);
        $scholarship = Scholarship::create($scholarshipData);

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
        StudentActivityLog::create([
            'student_id' => $request->user()->id ?? $request->created_by,
            'activity_type' => 'scholarship_creation',
            'description' => 'Created scholarship: ' . $scholarship->title,
            'reference_id' => $scholarship->id,
        ]);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $scholarship = Scholarship::with(['scholarshipType', 'createdBy', 'images'])->findOrFail($id);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'deadline' => 'sometimes|required|date',
            'application_link' => 'sometimes|required|url',
            'scholarship_type_id' => 'sometimes|nullable|exists:scholarship_types,id',
            'created_by' => 'sometimes|required|exists:users,id',
            'country' => 'nullable|string|max:100',
            'target_countries' => 'nullable|string',
            'funding_type' => 'nullable|in:fully_funded,partially_funded,paid',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update($request->all());

        return new ScholarshipResource($scholarship);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->delete();

        return response()->json(['message' => 'Scholarship deleted successfully']);
    }

    /**
     * Get scholarships by type.
     */
    public function getByType($typeId)
    {
        $validator = Validator::make(['scholarship_type_id' => $typeId], [
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarships = Scholarship::where('scholarship_type_id', $typeId)
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'asc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships by creator.
     */
    public function getByCreator($creatorId)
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
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships with upcoming deadlines.
     */
    public function getUpcomingDeadlines(Request $request)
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
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get expired scholarships.
     */
    public function getExpired()
    {
        $scholarships = Scholarship::where('deadline', '<=', now())
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'desc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Search scholarships by text.
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarships = Scholarship::where('title', 'like', '%'.$request->query.'%')
            ->orWhere('description', 'like', '%'.$request->query.'%')
            ->with(['scholarshipType', 'createdBy'])
            ->orderBy('deadline', 'asc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarship statistics.
     */
    public function getStatistics()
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
     */
    public function getFeatured(Request $request)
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
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get dashboard overview.
     */
    public function getDashboardOverview()
    {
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
     */
    public function activate($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update(['is_active' => true]);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Deactivate a scholarship.
     */
    public function deactivate($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update(['is_active' => false]);

        return new ScholarshipResource($scholarship);
    }
}
