<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\College;
use Illuminate\Http\JsonResponse;

class CollegeController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $colleges = College::withCount('departments')->paginate(10);
            return response()->json([
                'success' => true,
                'data' => $colleges
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load colleges',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $college = College::with('departments')->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $college
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'College not found'
            ], 404);
        }
    }
}
