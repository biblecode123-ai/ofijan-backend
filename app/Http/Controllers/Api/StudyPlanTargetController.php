<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudyPlanTargetController extends Controller
{
    public function index($study_plan)
    {
        $studyPlan = \App\Models\StudyPlan::findOrFail($study_plan);
        
        // Ensure the user has access to this study plan
        if (auth()->user()->role === 'student' && $studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $targets = \App\Models\StudyPlanTarget::where('study_plan_id', $study_plan)
            ->with(['course', 'chapter', 'topic'])
            ->get();

        return \App\Http\Resources\StudyPlanTargetResource::collection($targets);
    }

    public function store(\App\Http\Requests\StoreStudyPlanTargetRequest $request, $study_plan)
    {
        $studyPlan = \App\Models\StudyPlan::findOrFail($study_plan);

        if (auth()->user()->role === 'student' && $studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $targetsData = $request->validated('targets');
        $createdTargets = [];

        foreach ($targetsData as $targetData) {
            $createdTargets[] = $studyPlan->targets()->create([
                'target_type' => $targetData['target_type'],
                'course_id' => $targetData['course_id'] ?? null,
                'chapter_id' => $targetData['chapter_id'] ?? null,
                'topic_id' => $targetData['topic_id'] ?? null,
                'sub_topic_id' => $targetData['sub_topic_id'] ?? null,
            ]);
        }

        $studyPlan->load('targets');

        return response()->json([
            'message' => 'Study plan targets created successfully.',
            'targets' => \App\Http\Resources\StudyPlanTargetResource::collection($createdTargets)
        ], 201);
    }

    public function destroy($id)
    {
        $target = \App\Models\StudyPlanTarget::findOrFail($id);
        
        $studyPlan = $target->studyPlan;
        if (auth()->user()->role === 'student' && $studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $target->delete();

        return response()->json(['message' => 'Study plan target deleted successfully.']);
    }
}
