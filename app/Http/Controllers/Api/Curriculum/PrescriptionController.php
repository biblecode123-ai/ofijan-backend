<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Services\Curriculum\WeaknessDetectionService;
use App\Services\Curriculum\StudyPrescriptionService;
use App\Models\StudyPrescription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function __construct(
        private WeaknessDetectionService $weaknessService,
        private StudyPrescriptionService $prescriptionService
    ) {}

    public function weaknesses(Request $request): JsonResponse
    {
        $userId = $request->query('user_id', auth()->id());
        $type = $request->query('type', 'topic');

        $results = match ($type) {
            'chapter' => $this->weaknessService->analyzeByChapters($userId),
            'course' => $this->weaknessService->analyzeByCourses($userId),
            default => $this->weaknessService->analyzeByTopics($userId),
        };

        return response()->json([
            'data' => [
                'analysis_type' => $type,
                'results' => $results,
            ],
        ]);
    }

    public function refreshWeaknesses(Request $request): JsonResponse
    {
        $userId = $request->query('user_id', auth()->id());
        $snapshots = $this->weaknessService->takeSnapshot($userId);

        return response()->json([
            'data' => $snapshots,
            'message' => 'Weakness analysis refreshed',
        ]);
    }

    public function generatePrescription(Request $request): JsonResponse
    {
        $userId = $request->input('user_id', auth()->id());
        $prescription = $this->prescriptionService->generatePrescription($userId);

        return response()->json(['data' => $prescription], 201);
    }

    public function latestPrescription(): JsonResponse
    {
        $prescription = $this->prescriptionService->getLatestPrescription(auth()->id());

        if (!$prescription) {
            return response()->json(['data' => null, 'message' => 'No active prescription found']);
        }

        return response()->json(['data' => $prescription]);
    }

    public function prescriptionHistory(): JsonResponse
    {
        return response()->json([
            'data' => $this->prescriptionService->getPrescriptionHistory(auth()->id()),
        ]);
    }

    public function markCompleted(int $id): JsonResponse
    {
        $this->prescriptionService->markPrescriptionCompleted($id);
        return response()->json(['message' => 'Prescription marked as completed']);
    }

    public function showPrescription(int $id): JsonResponse
    {
        $prescription = StudyPrescription::findOrFail($id);
        return response()->json(['data' => $prescription]);
    }
}
