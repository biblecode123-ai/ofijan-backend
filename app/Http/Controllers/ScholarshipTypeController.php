<?php

namespace App\Http\Controllers;

use App\Http\Resources\ScholarshipTypeResource;
use App\Models\ScholarshipType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ScholarshipTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $scholarshipTypes = ScholarshipType::withCount('scholarships')->get();
        return ScholarshipTypeResource::collection($scholarshipTypes);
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
            'name' => 'nullable|string|max:255',
            'type_name' => 'required|string|max:255|unique:scholarship_types,type_name',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarshipType = ScholarshipType::create($request->all());
        return new ScholarshipTypeResource($scholarshipType);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $scholarshipType = ScholarshipType::withCount('scholarships')->findOrFail($id);
        return new ScholarshipTypeResource($scholarshipType);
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
            'name' => 'nullable|string|max:255',
            'type_name' => 'sometimes|required|string|max:255|unique:scholarship_types,type_name,' . $id,
            'description' => 'sometimes|required|string',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $scholarshipType = ScholarshipType::findOrFail($id);
        $scholarshipType->update($request->all());
        
        return new ScholarshipTypeResource($scholarshipType);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $scholarshipType = ScholarshipType::findOrFail($id);
        
        // Check if there are any scholarships associated with this type
        $scholarshipCount = $scholarshipType->scholarships()->count();
        if ($scholarshipCount > 0) {
            return response()->json([
                'message' => 'Cannot delete scholarship type with associated scholarships',
                'scholarship_count' => $scholarshipCount
            ], 422);
        }
        
        $scholarshipType->delete();

        return response()->json(['message' => 'Scholarship type deleted successfully']);
    }

    /**
     * Get active scholarship types.
     *
     * @return \Illuminate\Http\Response
     */
    public function getActive()
    {
        $scholarshipTypes = ScholarshipType::where('is_active', true)
            ->withCount('scholarships')
            ->orderBy('type_name', 'asc')
            ->get();

        return ScholarshipTypeResource::collection($scholarshipTypes);
    }

    /**
     * Get scholarship types with scholarships.
     *
     * @return \Illuminate\Http\Response
     */
    public function getWithScholarships()
    {
        $scholarshipTypes = ScholarshipType::whereHas('scholarships')
            ->with(['scholarships' => function ($query) {
                $query->where('is_active', true)
                    ->where('deadline', '>', now())
                    ->orderBy('deadline', 'asc')
                    ->limit(5);
            }])
            ->withCount('scholarships')
            ->orderBy('type_name', 'asc')
            ->get();

        return ScholarshipTypeResource::collection($scholarshipTypes);
    }

    /**
     * Search scholarship types by name.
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

        $scholarshipTypes = ScholarshipType::where('type_name', 'like', '%' . $request->query . '%')
            ->orWhere('description', 'like', '%' . $request->query . '%')
            ->withCount('scholarships')
            ->orderBy('type_name', 'asc')
            ->get();

        return ScholarshipTypeResource::collection($scholarshipTypes);
    }

    /**
     * Get scholarship type statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalTypes = ScholarshipType::count();
        $activeTypes = ScholarshipType::where('is_active', true)->count();
        $inactiveTypes = ScholarshipType::where('is_active', false)->count();
        
        $typesWithScholarships = ScholarshipType::whereHas('scholarships')->count();
        $typesWithoutScholarships = ScholarshipType::whereDoesntHave('scholarships')->count();
        
        $scholarshipCounts = ScholarshipType::withCount('scholarships')
            ->orderBy('scholarships_count', 'desc')
            ->limit(10)
            ->get();

        $totalScholarships = ScholarshipType::withCount('scholarships')->get()->sum('scholarships_count');
        $averageScholarshipsPerType = $totalTypes > 0 ? round($totalScholarships / $totalTypes, 2) : 0;

        return response()->json([
            'total_types' => $totalTypes,
            'active_types' => $activeTypes,
            'inactive_types' => $inactiveTypes,
            'types_with_scholarships' => $typesWithScholarships,
            'types_without_scholarships' => $typesWithoutScholarships,
            'total_scholarships' => $totalScholarships,
            'average_scholarships_per_type' => $averageScholarshipsPerType,
            'top_types_by_scholarship_count' => ScholarshipTypeResource::collection($scholarshipCounts),
        ]);
    }

    /**
     * Activate a scholarship type.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function activate($id)
    {
        $scholarshipType = ScholarshipType::findOrFail($id);
        $scholarshipType->update(['is_active' => true]);

        return new ScholarshipTypeResource($scholarshipType);
    }

    /**
     * Deactivate a scholarship type.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deactivate($id)
    {
        $scholarshipType = ScholarshipType::findOrFail($id);
        $scholarshipType->update(['is_active' => false]);

        return new ScholarshipTypeResource($scholarshipType);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalTypes = ScholarshipType::count();
        $activeTypes = ScholarshipType::where('is_active', true)->count();
        $typesWithScholarships = ScholarshipType::whereHas('scholarships')->count();
        $typesWithoutScholarships = ScholarshipType::whereDoesntHave('scholarships')->count();

        $recentTypes = ScholarshipType::withCount('scholarships')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $popularTypes = ScholarshipType::withCount('scholarships')
            ->orderBy('scholarships_count', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'overview' => [
                'total_types' => $totalTypes,
                'active_types' => $activeTypes,
                'types_with_scholarships' => $typesWithScholarships,
                'types_without_scholarships' => $typesWithoutScholarships,
            ],
            'recent_types' => ScholarshipTypeResource::collection($recentTypes),
            'popular_types' => ScholarshipTypeResource::collection($popularTypes),
        ]);
    }

    /**
     * Get scholarship types by activity status.
     *
     * @param  string  $status
     * @return \Illuminate\Http\Response
     */
    public function getByStatus($status)
    {
        $validator = Validator::make(['is_active' => $status], [
            'is_active' => 'required|in:true,false,active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Convert string status to boolean
        $isActive = in_array($status, ['true', 'active']);

        $scholarshipTypes = ScholarshipType::where('is_active', $isActive)
            ->withCount('scholarships')
            ->orderBy('type_name', 'asc')
            ->get();

        return ScholarshipTypeResource::collection($scholarshipTypes);
    }
}
