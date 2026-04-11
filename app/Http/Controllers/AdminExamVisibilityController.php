<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * Admin Exam Visibility Controller
 * 
 * This controller allows administrators to control exam visibility
 * and access settings for student exam access without login
 */
class AdminExamVisibilityController extends Controller
{
    /**
     * Update exam visibility settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'allow_public_without_login' => 'required|boolean',
            'require_admin_approval_for_public' => 'required|boolean',
        ]);

        // Update all exams with the new settings
        $exams = Exam::all();
        
        foreach ($exams as $exam) {
            $exam->update([
                'is_public' => $request->allow_public_without_login ?? false,
                'is_featured' => $request->input('is_featured', false),
                'show_in_public_list' => $request->input('show_in_public_list', true),
                'allow_student_access_without_login' => $request->allow_student_access_without_login ?? false,
                'require_admin_approval_for_public' => $request->require_admin_approval_for_public ?? false,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Exam visibility settings updated successfully',
            'updated_exams' => $exams->count()
        ]);
    }

    /**
     * Get exam visibility settings
     */
    public function getSettings()
    {
        $settings = [
            'allow_public_without_login' => false, // Default: require login
            'require_admin_approval_for_public' => false, // Default: no approval needed
        ];

        return response()->json([
            'status' => 'success',
            'data' => $settings
        ]);
    }
}
