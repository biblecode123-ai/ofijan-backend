# Public API Endpoints for Student Access

This document outlines the public API endpoints that allow students to access exams and questions without login requirements.

## 🎯 Purpose
Enable external applications, mobile apps, and frontend clients to access Ofijan educational content without requiring user authentication.

---

## 🔐 Security Considerations
- **Rate Limiting**: Apply appropriate rate limits to prevent abuse
- **Input Validation**: Validate all input parameters
- **Data Filtering**: Ensure sensitive data is properly filtered
- **CORS Headers**: Include proper cross-origin headers
- **Error Handling**: Return meaningful error messages

---

## 📚 Public Exam APIs

### 1. Public Exam Listing
```http
GET /api/exams/public
```
**Purpose**: List all publicly available exams
**Authentication**: None required
**Response**: 
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "title": "General Knowledge Test",
      "description": "Test your general knowledge",
      "category": "General",
      "difficulty": "medium",
      "question_count": 50,
      "duration_minutes": 60,
      "is_active": true,
      "created_at": "2026-04-11T10:00:00Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 20,
    "total": 45
  }
}
```

### 2. Public Exam Details
```http
GET /api/exams/public/{id}
```
**Purpose**: Get detailed information about a specific public exam
**Authentication**: None required
**Parameters**: 
- `id` (integer, required) - Exam ID

### 3. Public Exam Categories
```http
GET /api/exams/public/categories
```
**Purpose**: Get categories for public exam browsing
**Authentication**: None required

### 4. Public Exam Questions
```http
GET /api/exams/public/{id}/questions
```
**Purpose**: Get all questions for a specific public exam
**Authentication**: None required
**Features**:
- Returns questions with options
- Includes question metadata (difficulty, points, etc.)
- Supports pagination for large question sets

### 5. Start Public Exam Attempt
```http
POST /api/exams/public/{id}/start
```
**Purpose**: Start taking a public exam without login
**Authentication**: None required
**Response**: Returns attempt ID for tracking progress

### 6. Submit Public Exam Answers
```http
POST /api/exams/public/attempt/{id}/submit
```
**Purpose**: Submit answers for a public exam attempt
**Authentication**: None required
**Features**:
- Validates answer format
- Tracks completion status
- Returns immediate feedback

---

## 🔧 Implementation Requirements

### New Controller: PublicExamController
Create a new controller to handle these endpoints:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class PublicExamController extends Controller
{
    /**
     * Get public exams with pagination and filtering
     */
    public function index(Request $request)
    {
        $query = Exam::where('is_public', true)
            ->where('is_active', true)
            ->with(['category', 'topic']);
            
        // Apply filters
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request->category)) {
                $q->where('categories.id', $request->category);
            });
        }
        
        if ($request->has('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }
        
        $exams = $query->paginate(20);
        
        return response()->json([
            'status' => 'success',
            'data' => $exams
        ]);
    }
    
    /**
     * Get public exam details
     */
    public function show($id)
    {
        $exam = Exam::where('is_public', true)
            ->where('is_active', true)
            ->with(['category', 'topic', 'questions'])
            ->findOrFail($id);
            
        return response()->json([
            'status' => 'success',
            'data' => $exam
        ]);
    }
    
    /**
     * Get public exam questions
     */
    public function getQuestions($id)
    {
        $exam = Exam::where('is_public', true)
            ->where('is_active', true)
            ->findOrFail($id);
            
        $questions = $exam->questions()
            ->with('options')
            ->paginate(10);
            
        return response()->json([
            'status' => 'success',
            'data' => $questions
        ]);
    }
    
    /**
     * Start public exam attempt
     */
    public function startAttempt($id, Request $request)
    {
        $exam = Exam::where('is_public', true)
            ->where('is_active', true)
            ->findOrFail($id);
            
        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => null, // Public attempt - no student ID
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'started_at' => now(),
        ]);
        
        return response()->json([
            'status' => 'success',
            'data' => [
                'attempt_id' => $attempt->id,
                'exam' => $exam,
                'message' => 'Exam attempt started'
            ]
        ], 201);
    }
    
    /**
     * Submit public exam answers
     */
    public function submitAnswer($attemptId, $questionId, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question_id' => 'required|integer',
            'answer' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Process answer submission logic here
        
        return response()->json([
            'status' => 'success',
            'message' => 'Answer submitted successfully'
        ]);
    }
}
```

### Route Registration
Add to `routes/api.php`:

```php
// Public Exam Routes (no authentication required)
Route::get('/exams/public', [PublicExamController::class, 'index']);
Route::get('/exams/public/{id}', [PublicExamController::class, 'show']);
Route::get('/exams/public/categories', [PublicExamController::class, 'getCategories']);
Route::get('/exams/public/{id}/questions', [PublicExamController::class, 'getQuestions']);
Route::post('/exams/public/{id}/start', [PublicExamController::class, 'startAttempt']);
Route::post('/exams/public/attempt/{id}/submit', [PublicExamController::class, 'submitAnswer']);
```

---

## 🚀 Benefits

### For Students
- **No Login Required**: Access educational content instantly
- **Mobile Friendly**: Optimized for mobile applications
- **Practice Mode**: Try exams without account creation
- **Open Access**: Compatible with external educational platforms

### For Frontend Developers
- **Simple Integration**: Standard RESTful API patterns
- **No Authentication**: Reduced complexity for public endpoints
- **Consistent Responses**: Predictable JSON structure
- **Rate Limiting Info**: Clear documentation for client-side handling

### For Administrators
- **Content Control**: Easy to manage public vs. private content
- **Analytics**: Track public exam usage and engagement
- **Security**: Monitor public access patterns and prevent abuse

---

## 📋 Next Steps

1. **Implement PublicExamController** with the methods shown above
2. **Add comprehensive input validation** for all public endpoints
3. **Implement rate limiting** specifically for public endpoints
4. **Add proper error handling** and logging
5. **Update existing Exam model** to support `is_public` flag
6. **Test thoroughly** with various client scenarios

---

## 🔐 Security Notes

- Public endpoints should have **higher rate limits** than authenticated endpoints
- Consider implementing **CAPTCHA** for exam start attempts to prevent bots
- Add **IP-based tracking** for public exam attempts
- Implement **content filtering** to prevent inappropriate material access
- Use **HTTPS** in production for all public endpoints

This implementation will enable students to access educational content without barriers while maintaining security and control for administrators.
