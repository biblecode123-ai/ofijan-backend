# Ofijan Exam & Question Workflow Documentation

## Overview

This document explains the complete workflow of how Exams and Questions are structured, related, and managed in the Ofijan system.

---

## Database Architecture

### Core Tables

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                              EXAM SYSTEM                                      │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────┐      ┌─────────────────┐
│  exam_categories│◄─────│     exams       │
├─────────────────┤      ├─────────────────┤
│ id              │      │ id              │
│ category_name   │      │ exam_title      │
│ slug            │      │ category_id (FK)│
│ time_limit_mins │      │ total_time      │
│ is_active       │      │ is_active       │
└─────────────────┘      │ is_premium      │
         │               │ password        │
         │               │ created_by (FK) │
         │               └─────────────────┘
         │                      │
         │                      │
         ▼                      ▼
┌─────────────────┐      ┌─────────────────┐
│     topics      │      │    questions    │
├─────────────────┤      ├─────────────────┤
│ id              │      │ id              │
│ topic_name      │      │ exam_id (FK)    │ ──► Belongs to exam
│ category_id (FK)│      │ topic_id (FK)   │ ──► Belongs to topic
│ description     │      │ question_text   │
└─────────────────┘      │ question_type   │
                         └─────────────────┘
                          
         Note: Exam and Topic are ONLY related through Questions
                                │
                                ▼
                       ┌─────────────────┐
                       │ question_options│
                       ├─────────────────┤
                       │ id              │
                       │ question_id (FK)│
                       │ option_text     │
                       │ is_correct      │
                       └─────────────────┘
```

### Supporting Tables

```
┌─────────────────────┐    ┌─────────────────────┐    ┌─────────────────────┐
│   exam_attempts     │    │      leaderboards   │    │    subscriptions    │
├─────────────────────┤    ├─────────────────────┤    ├─────────────────────┤
│ id                  │    │ id                  │    │ id                  │
│ user_id (FK)        │    │ student_id (FK)     │    │ user_id (FK)        │
│ exam_id (FK)        │    │ exam_id (FK)        │    │ plan_id             │
│ exam_mode_id (FK)   │    │ category_id (FK)    │    │ status              │
│ score               │    │ score               │    │ start_date          │
│ correct_answers     │    │ total_points        │    │ end_date            │
│ wrong_answers       │    │ rank                │    │ is_premium          │
│ skipped_answers     │    │ is_premium          │    └─────────────────────┘
│ start_time          │    └─────────────────────┘
│ end_time            │
│ status              │
│ time_expired        │
└─────────────────────┘
```

---

## Key Relationships

### 1. Exam to Questions (One-to-Many)
**No direct relationship between Exam and Topic.** Questions are the bridge.

```php
// Exam model
public function questions()
{
    return $this->hasMany(Question::class, 'exam_id');
}

// Question model
public function exam()
{
    return $this->belongsTo(Exam::class, 'exam_id');
}
```

### 2. Topic to Questions (One-to-Many)
**Topic is independent of Exam.** Questions belong to both.

```php
// Topic model
public function questions()
{
    return $this->hasMany(Question::class, 'topic_id');
}

// Question model
public function topic()
{
    return $this->belongsTo(Topic::class, 'topic_id');
}
```

### Important Note
```
┌─────────┐         ┌─────────┐         ┌─────────┐
│  Exam   │◄───────│ Question│───────►│  Topic  │
└─────────┘         └─────────┘         └─────────┘
       │                                  │
       │                                  │
       └────────►  Category  ◄────────────┘
```

- **Exam** has a `category_id` (links to exam_categories)
- **Topic** has a `category_id` (links to exam_categories)
- **Question** has BOTH `exam_id` AND `topic_id`
- There is NO direct `exam_id` on topics table

### 3. Question to Options (One-to-Many)
```php
// Question model
public function options()
{
    return $this->hasMany(QuestionOption::class, 'question_id');
}

// QuestionOption model
public function question()
{
    return $this->belongsTo(Question::class, 'question_id');
}
```

### 4. Exam Attempts (Many-to-Many with metadata)
```php
// User model
public function examAttempts()
{
    return $this->hasMany(ExamAttempt::class, 'user_id');
}

// Exam model
public function examAttempts()
{
    return $this->hasMany(ExamAttempt::class, 'exam_id');
}
```

---

## Recent Migration Changes (April 2025)

### 1. Enforced Topic-Exam Relationships (2026_04_15_000001)

**Before**: Questions could exist without exam_id or topic_id (nullable)
**After**: Questions MUST belong to both an exam AND a topic

```php
// Migration enforces:
// - exam_id: NOT NULL with cascade delete
// - topic_id: NOT NULL with cascade delete
// - Orphaned questions (without exam/topic) are deleted
```

**Impact**: 
- Data integrity is enforced at database level
- Questions cannot exist without context
- Cascading deletes maintain referential integrity

### 2. Exam Attempts & Leaderboard Fixes (2026_04_15_000002)

**Changes**:
- `exam_attempts.user_id` is now NOT NULL
- Added `category_id` to leaderboards for category-based rankings
- Added `is_premium` flag to track premium users
- Added performance indexes for common queries

**Indexes Added**:
- `idx_attempts_user_exam` - Fast user attempt lookups
- `idx_leaderboard_category_score` - Fast category rankings
- `idx_subscriptions_status_start` - Fast revenue queries

### 3. Refactored Exam-Question Relationship (2026_04_04)

**Before**: Many-to-Many via `exam_questions` bridge table
**After**: One-to-Many with direct `exam_id` on questions

**Rationale**: 
- Simpler queries
- Clear ownership (each question belongs to exactly one exam)
- Easier ordering with `order_number` column

---

## Question Types

| Type | Description | Options Required |
|------|-------------|------------------|
| `multiple_choice` | Standard A/B/C/D questions | 4+ options, 1 correct |
| `true_false` | Binary true/false questions | 2 options (True, False) |
| `matching` | Match items from two columns | Multiple pairs |
| `essay` | Free-text response | 0 options (text answer) |
| `blank` | Fill-in-the-blank | Answer stored in blank_answer table |

---

## Workflow Examples

### 1. Creating an Exam from a Topic

```php
// ExamController::createFromTopic()
public function createFromTopic(Request $request)
{
    // 1. Get the topic
    $topic = Topic::with('category')->findOrFail($request->topic_id);
    
    // 2. Get all approved questions for this topic
    $questions = Question::where('topic_id', $topic->id)
        ->where('approved', true)
        ->get();
    
    // 3. Create the exam
    $exam = Exam::create([
        'exam_title' => $topic->topic_name . ' Assessment',
        'category_id' => $topic->category_id,
        'total_time' => 30,
        'created_by' => auth()->id(),
    ]);
    
    // 4. Attach questions (set exam_id on each question)
    foreach ($questions as $index => $question) {
        $question->update([
            'exam_id' => $exam->id,
            'order_number' => $index + 1,
        ]);
    }
}
```

### 2. Taking an Exam

```php
// ExamAttemptController
public function startExam(Request $request, $examId)
{
    $exam = Exam::with('questions.options')->findOrFail($examId);
    
    // Create attempt record
    $attempt = ExamAttempt::create([
        'user_id' => auth()->id(),
        'exam_id' => $exam->id,
        'start_time' => now(),
        'status' => 'in_progress',
        'total_questions' => $exam->questions->count(),
    ]);
    
    return response()->json([
        'attempt_id' => $attempt->id,
        'exam' => $exam,
        'questions' => $exam->questions->shuffle(), // Shuffle for randomness
        'time_limit_seconds' => $exam->total_time * 60,
    ]);
}
```

### 3. Submitting Answers

```php
public function submitAnswer(Request $request, $attemptId)
{
    $attempt = ExamAttempt::findOrFail($attemptId);
    
    // Validate this is the user's attempt
    if ($attempt->user_id !== auth()->id()) {
        abort(403);
    }
    
    // Record the answer
    $answer = StudentAnswer::create([
        'attempt_id' => $attempt->id,
        'question_id' => $request->question_id,
        'selected_option_id' => $request->option_id,
        'is_correct' => $this->checkAnswer($request->question_id, $request->option_id),
    ]);
    
    return response()->json(['correct' => $answer->is_correct]);
}
```

### 4. Completing an Exam

```php
public function finishExam($attemptId)
{
    $attempt = ExamAttempt::with('studentAnswers')->findOrFail($attemptId);
    
    // Calculate score
    $correct = $attempt->studentAnswers->where('is_correct', true)->count();
    $total = $attempt->total_questions;
    $score = ($correct / $total) * 100;
    
    // Update attempt
    $attempt->update([
        'end_time' => now(),
        'score' => $score,
        'correct_answers' => $correct,
        'wrong_answers' => $total - $correct,
        'status' => 'completed',
    ]);
    
    // Update leaderboard
    Leaderboard::updateOrCreate(
        ['student_id' => $attempt->user_id, 'exam_id' => $attempt->exam_id],
        ['score' => $score, 'rank' => $this->calculateRank($score)]
    );
}
```

---

## Quiz System Features

### Daily Quiz
- Identified by category slug: `daily-quiz` or `quiz`
- All quizzes are premium-only (`is_premium = true`)
- Default time limit: 24 minutes (1440 seconds)
- Users can attempt only once per quiz

### Gaming Mode
- Identified by category slug: `gaming`
- Competitive leaderboard
- Time-based scoring bonuses

### Time-Limited Exams
- Category-level time limits (`time_limit_minutes`)
- Countdown timer visible to students
- Auto-submit when time expires

---

## Security & Data Integrity

### Foreign Key Constraints
- All relationships use `cascadeOnDelete()`
- Deleting an exam deletes all its questions
- Deleting a topic deletes all its questions
- Deleting a user deletes all their attempts

### Validation Rules
```php
// Question creation validation
$validator = Validator::make($request->all(), [
    'question_text' => 'required|string',
    'question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
    'topic_id' => 'required|exists:topics,id',
    'exam_id' => 'required|exists:exams,id',
    'points' => 'nullable|integer|min:1',
]);
```

### Authorization
- Questions can only be edited by creator or admin
- Exams can only be modified by creator or admin
- Attempts are private (only owner can view)

---

## API Endpoints

### Exams
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/exams` | List all active exams |
| GET | `/api/exams/{id}` | Get exam details with questions |
| POST | `/api/exams` | Create new exam |
| POST | `/api/exams/from-topic` | Create exam from topic |
| PUT | `/api/exams/{id}` | Update exam |
| DELETE | `/api/exams/{id}` | Soft delete exam |

### Questions
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/questions` | List all questions |
| GET | `/api/questions/{id}` | Get question details |
| POST | `/api/questions` | Create new question |
| PUT | `/api/questions/{id}` | Update question |
| DELETE | `/api/questions/{id}` | Delete question |

### Exam Attempts
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/exams/{id}/start` | Start new attempt |
| POST | `/api/attempts/{id}/answer` | Submit answer |
| POST | `/api/attempts/{id}/finish` | Complete attempt |
| GET | `/api/my-attempts` | Get user's attempts |

---

## Common Queries

### Get Exam with Questions and Options
```php
$exam = Exam::with(['questions.options', 'category'])
    ->where('id', $examId)
    ->first();
```

### Get Topic with Question Count
```php
$topic = Topic::withCount('questions')->find($topicId);
```

### Get Leaderboard for Exam
```php
$leaderboard = Leaderboard::where('exam_id', $examId)
    ->orderBy('score', 'desc')
    ->orderBy('time_taken', 'asc')
    ->take(10)
    ->get();
```

### Get User's Best Attempt
```php
$bestAttempt = ExamAttempt::where('user_id', $userId)
    ->where('exam_id', $examId)
    ->orderBy('score', 'desc')
    ->first();
```

---

## Troubleshooting

### Issue: "Cannot create question without exam_id"
**Cause**: The April 15 migration made `exam_id` NOT NULL
**Solution**: Always provide `exam_id` when creating questions

### Issue: "Questions deleted when exam deleted"
**Cause**: Cascade delete is active
**Solution**: Archive exams instead of deleting them (use soft deletes)

### Issue: "Duplicate questions in multiple exams"
**Cause**: The refactored relationship (April 4) removed many-to-many
**Solution**: Clone questions instead of sharing them

---

## Best Practices

1. **Always use transactions** when creating questions with options
2. **Validate question types** match the provided data structure
3. **Use eager loading** (`with()`) to avoid N+1 queries
4. **Check premium status** before allowing quiz access
5. **Log all attempts** for analytics and debugging
