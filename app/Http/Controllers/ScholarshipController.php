<?php

namespace App\Http\Controllers;

use App\Http\Resources\ScholarshipResource;
use App\Models\Scholarship;
use App\Models\ScholarshipType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ScholarshipController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $scholarships = Scholarship::with(['type', 'creator'])->get();
        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'required|string',
            'application_deadline' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
            'created_by' => 'required|exists:users,id',
            'status' => 'nullable|in:active,inactive,expired',
            'max_applicants' => 'nullable|integer|min:1',
            'application_link' => 'nullable|url',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarship = Scholarship::create($request->all());
        return new ScholarshipResource($scholarship);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $scholarship = Scholarship::with(['type', 'creator'])->findOrFail($id);
        return new ScholarshipResource($scholarship);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'requirements' => 'sometimes|required|string',
            'benefits' => 'sometimes|required|string',
            'application_deadline' => 'sometimes|required|date',
            'amount' => 'sometimes|required|numeric|min:0',
            'currency' => 'sometimes|required|string|max:10',
            'scholarship_type_id' => 'sometimes|required|exists:scholarship_types,id',
            'status' => 'nullable|in:active,inactive,expired',
            'max_applicants' => 'nullable|integer|min:1',
            'application_link' => 'nullable|url',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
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
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->delete();

        return response()->json(['message' => 'Scholarship deleted successfully']);
    }

    /**
     * Get active scholarships.
     *
     * @return \Illuminate\Http\Response
     */
    public function getActive()
    {
        $scholarships = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now())
            ->with(['type', 'creator'])
            ->orderBy('application_deadline', 'asc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships by type.
     *
     * @param  int  $typeId
     * @return \Illuminate\Http\Response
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
            ->with(['type', 'creator'])
            ->orderBy('application_deadline', 'asc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships by creator.
     *
     * @param  int  $creatorId
     * @return \Illuminate\Http\Response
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
            ->with(['type', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships with upcoming deadlines.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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

        $scholarships = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now())
            ->where('application_deadline', '<=', $deadline)
            ->with(['type', 'creator'])
            ->orderBy('application_deadline', 'asc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get expired scholarships.
     *
     * @return \Illuminate\Http\Response
     */
    public function getExpired()
    {
        $scholarships = Scholarship::where('application_deadline', '<=', now())
            ->orWhere('status', 'expired')
            ->with(['type', 'creator'])
            ->orderBy('application_deadline', 'desc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Search scholarships by text.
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

        $scholarships = Scholarship::where('title', 'like', '%' . $request->query . '%')
            ->orWhere('description', 'like', '%' . $request->query . '%')
            ->orWhere('benefits', 'like', '%' . $request->query . '%')
            ->with(['type', 'creator'])
            ->orderBy('application_deadline', 'asc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarships by amount range.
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

        $query = Scholarship::with(['type', 'creator']);

        if ($request->has('min_amount')) {
            $query->where('amount', '>=', $request->min_amount);
        }

        if ($request->has('max_amount')) {
            $query->where('amount', '<=', $request->max_amount);
        }

        if ($request->has('currency')) {
            $query->where('currency', $request->currency);
        }

        $scholarships = $query->orderBy('amount', 'desc')->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get scholarship statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalScholarships = Scholarship::count();
        $activeScholarships = Scholarship::where('status', 'active')->count();
        $expiredScholarships = Scholarship::where('application_deadline', '<=', now())->count();
        $upcomingDeadlines = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now())
            ->where('application_deadline', '<=', now()->addDays(30))
            ->count();
        
        $scholarshipsByType = Scholarship::select('scholarship_type_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['type:id,type_name'])
            ->groupBy('scholarship_type_id')
            ->get();

        $scholarshipsByCreator = Scholarship::select('created_by')
            ->selectRaw('COUNT(*) as count')
            ->with(['creator:id,name'])
            ->groupBy('created_by')
            ->get();

        $totalAmount = Scholarship::sum('amount');
        $averageAmount = Scholarship::avg('amount');
        $maxAmount = Scholarship::max('amount');
        $minAmount = Scholarship::min('amount');

        return response()->json([
            'total_scholarships' => $totalScholarships,
            'active_scholarships' => $activeScholarships,
            'expired_scholarships' => $expiredScholarships,
            'upcoming_deadlines' => $upcomingDeadlines,
            'scholarships_by_type' => $scholarshipsByType,
            'scholarships_by_creator' => $scholarshipsByCreator,
            'amount_statistics' => [
                'total_amount' => $totalAmount,
                'average_amount' => round($averageAmount, 2),
                'max_amount' => $maxAmount,
                'min_amount' => $minAmount,
            ],
        ]);
    }

    /**
     * Get featured scholarships.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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

        $scholarships = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now())
            ->with(['type', 'creator'])
            ->orderBy('amount', 'desc')
            ->limit($limit)
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Activate a scholarship.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function activate($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update(['status' => 'active']);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Deactivate a scholarship.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deactivate($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update(['status' => 'inactive']);

        return new ScholarshipResource($scholarship);
    }

    /**
     * Get scholarships by status.
     *
     * @param  string  $status
     * @return \Illuminate\Http\Response
     */
    public function getByStatus($status)
    {
        $validator = Validator::make(['status' => $status], [
            'status' => 'required|in:active,inactive,expired',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarships = Scholarship::where('status', $status)
            ->with(['type', 'creator'])
            ->orderBy('application_deadline', 'asc')
            ->get();

        return ScholarshipResource::collection($scholarships);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalScholarships = Scholarship::count();
        $activeScholarships = Scholarship::where('status', 'active')->count();
        $expiredScholarships = Scholarship::where('application_deadline', '<=', now())->count();
        $upcomingDeadlines = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now())
            ->where('application_deadline', '<=', now()->addDays(7))
            ->count();

        $recentScholarships = Scholarship::with(['type', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $deadlineAlerts = Scholarship::where('status', 'active')
            ->where('application_deadline', '>', now())
            ->where('application_deadline', '<=', now()->addDays(7))
            ->with(['type', 'creator'])
            ->orderBy('application_deadline', 'asc')
            ->get();

        return response()->json([
            'overview' => [
                'total_scholarships' => $totalScholarships,
                'active_scholarships' => $activeScholarships,
                'expired_scholarships' => $expiredScholarships,
                'upcoming_deadlines' => $upcomingDeadlines,
            ],
            'recent_scholarships' => ScholarshipResource::collection($recentScholarships),
            'deadline_alerts' => ScholarshipResource::collection($deadlineAlerts),
        ]);
    }
}
