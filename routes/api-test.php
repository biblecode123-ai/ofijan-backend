<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Health check route - no auth required
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        return response()->json([
            'status' => 'ok',
            'database' => 'connected',
            'timestamp' => now()->toIso8601String()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'database' => 'disconnected',
            'error' => $e->getMessage()
        ], 500);
    }
});

// Debug route - check specific tables
Route::get('/debug/tables', function () {
    try {
        $tables = [
            'users' => DB::table('users')->count(),
            'exam_categories' => DB::table('exam_categories')->count(),
            'exams' => DB::table('exams')->count(),
            'questions' => DB::table('questions')->count(),
            'student_activity_logs' => DB::table('student_activity_logs')->count(),
            'exam_attempts' => DB::table('exam_attempts')->count(),
        ];
        
        return response()->json([
            'status' => 'ok',
            'table_counts' => $tables
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Test detailed analytics step by step
Route::get('/debug/analytics', function () {
    try {
        $results = [];
        
        // Test 1: Basic counts
        $results['users_count'] = DB::table('users')->count();
        $results['questions_count'] = DB::table('questions')->count();
        $results['exams_count'] = DB::table('exams')->count();
        
        // Test 2: Exam attempts
        $results['exam_attempts_count'] = DB::table('exam_attempts')->count();
        
        // Test 3: Categories
        $categories = DB::table('exam_categories')->get();
        $results['categories_count'] = $categories->count();
        $results['categories'] = $categories->pluck('category_name');
        
        // Test 4: Check for null values
        $results['null_category_names'] = DB::table('exam_categories')->whereNull('category_name')->count();
        
        return response()->json([
            'status' => 'ok',
            'results' => $results
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Test student activity logs
Route::get('/debug/activity-logs', function () {
    try {
        $results = [];
        
        // Check table exists
        $results['table_exists'] = DB::getSchemaBuilder()->hasTable('student_activity_logs');
        
        if ($results['table_exists']) {
            // Check columns
            $results['columns'] = DB::getSchemaBuilder()->getColumnListing('student_activity_logs');
            
            // Check data
            $results['count'] = DB::table('student_activity_logs')->count();
            
            // Check latest record
            $latest = DB::table('student_activity_logs')
                ->orderBy('created_at', 'desc')
                ->first();
            $results['latest_record'] = $latest ? 'exists' : 'none';
        }
        
        return response()->json([
            'status' => 'ok',
            'results' => $results
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Test premium users query
Route::get('/debug/premium-users', function () {
    try {
        $results = [];
        
        // Check if is_premium column exists
        $columns = DB::getSchemaBuilder()->getColumnListing('users');
        $results['has_is_premium'] = in_array('is_premium', $columns);
        
        if ($results['has_is_premium']) {
            $results['premium_count'] = DB::table('users')->where('is_premium', true)->count();
            $results['total_count'] = DB::table('users')->count();
        }
        
        return response()->json([
            'status' => 'ok',
            'results' => $results
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});
