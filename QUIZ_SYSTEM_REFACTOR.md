# Quiz System Refactor & Cleanup

## Overview

This document describes the comprehensive refactor of the Ofijan backend to focus exclusively on the **Quiz Exam Category** system. All non-quiz exam types have been removed or cleaned up.

---

## 🎯 Refactor Goals

1. **Apply Quiz Rules to Quiz Categories Only**: Daily Quiz (and Weekly/Monthly if exist) get special rules
2. **Keep All Other Categories**: Grade 6, 8, 12, COC, Exit, GAT, Job, Real exams remain unchanged
3. **Quiz Category Rules** (Daily/Weekly/Monthly only):
   - Premium-only access
   - 24-minute time limit (1440 seconds)
   - Single attempt per user per quiz
   - Auto-submit on time expiry
4. **Time-Based Leaderboard**: Only tracks quiz categories (Daily/Weekly/Monthly)
5. **User Analytics**: Tracks quiz category performance only
6. **System Analytics**: Admin dashboard for quiz participation stats

---

## 🗑️ Removed/Cleaned Features

### Removed Tables:
| Table | Reason |
|-------|--------|
| `daily_quizzes` | Redundant (using `exams` table instead) |
| `daily_quiz_questions` | Not needed for quiz system |
| `daily_quiz_answers` | Not needed for quiz system |

### All Exam Categories Kept:
| Category | Status | Quiz Rules Applied |
|----------|--------|-------------------|
| Grade 6 Exam | ✅ Kept | ❌ No - uses regular exam system |
| Grade 8 Exam | ✅ Kept | ❌ No - uses regular exam system |
| Grade 12 Exam | ✅ Kept | ❌ No - uses regular exam system |
| COC Exam | ✅ Kept | ❌ No - uses regular exam system |
| Exit Exam | ✅ Kept | ❌ No - uses regular exam system |
| GAT | ✅ Kept | ❌ No - uses regular exam system |
| Job Question | ✅ Kept | ❌ No - uses regular exam system |
| Real Exam | ✅ Kept | ❌ No - uses regular exam system |
| **Quiz** | ✅ Kept | ✅ **Yes** - 24min, single attempt, premium-only |

### Removed Exam Modes:
| Mode | Status |
|------|--------|
| study | ❌ Removed |
| test | ❌ Removed |
| gaming | ❌ Removed |
| real_state | ❌ Removed |

### Kept Exam Mode:
| Mode | Status |
|------|--------|
| quiz | ✅ Kept (only mode allowed) |

---

## ✅ New Files Created

### Migrations:
1. `@/database/migrations/2026_04_15_000003_quiz_system_cleanup.php`
   - Removes non-quiz categories
   - Removes daily_quizzes table
   - Creates user_exam_attempts table (single attempt enforcement)
   - Creates quiz_leaderboards table (time-based rankings)
   - Creates user_daily_analytics table
   - Creates system_analytics table

### Models:
1. `@/app/Models/UserExamAttempt.php` - Single attempt tracking
2. `@/app/Models/QuizLeaderboard.php` - Time-based leaderboard
3. `@/app/Models/UserDailyAnalytics.php` - User daily performance
4. `@/app/Models/SystemAnalytics.php` - System-wide analytics

### Controllers:
1. `@/app/Http/Controllers/QuizAttemptController.php` - Quiz attempts with strict rules
2. `@/app/Http/Controllers/QuizLeaderboardController.php` - Time-based leaderboards
3. `@/app/Http/Controllers/QuizAnalyticsController.php` - System analytics

### Seeders:
1. `@/database/seeders/QuizExamCategorySeeder.php` - Quiz categories only
2. `@/database/seeders/QuizSystemSeeder.php` - Quiz system data

---

## 🔧 Modified Files

### Updated Files:
1. `@/app/Models/Exam.php`
   - Added `is_premium` default to `true`
   - Added `total_time` default to `1440` (24 minutes)
   - Added `hasUserAttempted()` method
   - Added `getUserAttempt()` method
   - Added `scopePremiumOnly()` scope
   - Added `scopeQuizCategory()` scope

2. `@/routes/api.php`
   - Added quiz system routes with premium middleware

3. `@/app/Http/Kernel.php`
   - `premium` middleware already exists (CheckPremiumAccess)

---

## 📋 Quiz System Rules

### 1. Premium-Only Access (Quiz Categories Only)
```php
// Only Daily/Weekly/Monthly Quiz categories require premium
// Other categories (Grade 6, 8, etc.) use regular access rules
if (!$user->isPremium()) {
    return response()->json([
        'success' => false,
        'message' => 'Premium subscription required',
        'error' => 'Daily Quiz is premium-only.',
    ], 403);
}
```

### 2. 24-Minute Time Limit (Quiz Categories Only)
```php
// Only Daily/Weekly/Monthly Quiz have 24-minute limit
// Applied via migration to quiz category exams only
DB::table('exams')
    ->where('category_id', $dailyQuizCategoryId)
    ->update(['total_time' => 1440]); // 24 minutes
```

### 3. Single Attempt Per User (Quiz Categories Only)
```php
// Only enforced for Daily/Weekly/Monthly Quiz via user_exam_attempts table
// Other exam categories allow multiple attempts
$table->unique(['user_id', 'exam_id'], 'unique_user_exam_attempt');

// Check before allowing new quiz attempt
if ($exam->category->slug === 'daily-quiz' && $exam->hasUserAttempted($user->id)) {
    return response()->json([
        'error' => 'You can only attempt each Daily Quiz once.',
    ], 403);
}
```

### 4. Auto-Submit on Time Expiry
```php
public function hasTimeExpired(): bool
{
    return $this->getTimeElapsed() >= 1440; // 24 minutes
}

// Auto-submit when checking time remaining if expired
if ($userAttempt->hasTimeExpired()) {
    return $this->autoSubmit($examId);
}
```

---

## 🏆 Quiz Leaderboard System

### Single Quiz Category Leaderboard:
- Tracks only **Quiz** category performance
- Ranks users by total points across all quiz attempts
- Only premium users appear on leaderboard

### Points System:
- **Base Points**: 10 points per quiz completion
- **Bonus Points**: +5 points for score ≥ 90%
- **Ranking**: By total points, then accuracy rate

### API Endpoints:
```
GET /api/quiz/leaderboard           - Quiz leaderboard rankings
GET /api/quiz/leaderboard/user/{id} - User details
```

---

## 📊 Analytics System

### User Analytics (Daily Breakdown):
```php
UserDailyAnalytics::getDailyBreakdown($userId, $days = 30);
// Returns: date, points_earned, correct_answers, incorrect_answers, etc.
```

### User Overall Stats:
```php
UserDailyAnalytics::getOverallStats($userId);
// Returns: total_points, total_correct, accuracy_rate, active_days, etc.
```

### System Analytics:
```php
SystemAnalytics::getTodaySummary();
// Returns: participants, attempts, average_score, completion_rate, etc.
```

### Admin API Endpoints:
```
GET /api/quiz/analytics/today                    - Today's stats
GET /api/quiz/analytics/dashboard                - Dashboard summary
GET /api/quiz/analytics/7days                    - Last 7 days
GET /api/quiz/analytics/30days                   - Last 30 days
GET /api/quiz/analytics/range/{start}/{end}      - Custom range
```

---

## 🚀 API Endpoints

### Quiz Attempt Endpoints (Premium Only - Quiz Category):
```
POST   /api/quiz/exams/{id}/start         - Start quiz attempt
POST   /api/quiz/exams/{id}/submit        - Submit quiz answers
GET    /api/quiz/exams/{id}/time-remaining - Check remaining time
GET    /api/quiz/history                  - Get user's quiz history
```

### Leaderboard Endpoints (Premium Only):
```
GET /api/quiz/leaderboard                 - Quiz leaderboard rankings
GET /api/quiz/leaderboard/user/{id}      - User details
```

### Analytics Endpoints (Admin Only):
```
GET /api/quiz/analytics/today             - Today's analytics
GET /api/quiz/analytics/dashboard         - Dashboard data
GET /api/quiz/analytics/7days             - Last 7 days
GET /api/quiz/analytics/30days            - Last 30 days
GET /api/quiz/analytics/range/{start}/{end} - Date range
```

---

## 🗄️ Database Schema

### user_exam_attempts Table
```php
Schema::create('user_exam_attempts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
    $table->timestamp('attempted_at');
    $table->boolean('completed')->default(false);
    $table->timestamp('completed_at')->nullable();
    $table->timestamps();
    
    // Enforce single attempt
    $table->unique(['user_id', 'exam_id'], 'unique_user_exam_attempt');
    $table->index(['exam_id', 'completed'], 'idx_attempts_exam_completed');
});
```

### quiz_leaderboards Table
```php
Schema::create('quiz_leaderboards', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->integer('total_points')->default(0);
    $table->integer('correct_answers')->default(0);
    $table->integer('incorrect_answers')->default(0);
    $table->integer('quizzes_attempted')->default(0);
    $table->decimal('accuracy_rate', 5, 2)->default(0);
    $table->date('period_start');
    $table->date('period_end');
    $table->enum('period_type', ['daily', 'weekly', 'monthly']);
    $table->integer('rank')->nullable();
    $table->timestamps();
    
    $table->unique(['user_id', 'period_type', 'period_start'], 'unique_user_period');
    $table->index(['period_type', 'period_start', 'total_points'], 'idx_leaderboard_period_points');
});
```

### user_daily_analytics Table
```php
Schema::create('user_daily_analytics', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->date('date');
    $table->integer('points_earned')->default(0);
    $table->integer('correct_answers')->default(0);
    $table->integer('incorrect_answers')->default(0);
    $table->integer('quizzes_attempted')->default(0);
    $table->integer('quizzes_completed')->default(0);
    $table->decimal('accuracy_rate', 5, 2)->default(0);
    $table->timestamps();
    
    $table->unique(['user_id', 'date'], 'unique_user_date');
    $table->index(['date', 'points_earned'], 'idx_daily_points');
});
```

### system_analytics Table
```php
Schema::create('system_analytics', function (Blueprint $table) {
    $table->id();
    $table->date('date');
    $table->integer('total_participants')->default(0);
    $table->integer('total_attempts')->default(0);
    $table->integer('completed_attempts')->default(0);
    $table->decimal('average_score', 5, 2)->default(0);
    $table->decimal('average_accuracy', 5, 2)->default(0);
    $table->integer('new_premium_users')->default(0);
    $table->integer('total_quizzes')->default(0);
    $table->timestamps();
    
    $table->unique('date', 'unique_date');
});
```

---

## 🔄 Seeding Order

### To seed quiz system:
```bash
php artisan db:seed --class=QuizSystemSeeder
```

### Full database reset with quiz system:
```bash
php artisan migrate:fresh --seed --seeder=QuizSystemSeeder
```

---

## 📱 Usage Examples

### Start Quiz Attempt:
```bash
curl -X POST http://localhost:8000/api/quiz/exams/1/start \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json"
```

Response:
```json
{
  "success": true,
  "message": "Quiz attempt started",
  "data": {
    "attempt_id": 1,
    "exam_id": 1,
    "exam_title": "Daily Quiz - Jan 15",
    "time_limit": 1440,
    "time_remaining": 1440,
    "total_questions": 20
  }
}
```

### Submit Quiz:
```bash
curl -X POST http://localhost:8000/api/quiz/exams/1/submit \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "answers": [
      {"question_id": 1, "answer": "A"},
      {"question_id": 2, "answer": "B"}
    ]
  }'
```

### Get Daily Leaderboard:
```bash
curl http://localhost:8000/api/quiz/leaderboard/daily \
  -H "Authorization: Bearer TOKEN"
```

### Get User Details:
```bash
curl http://localhost:8000/api/quiz/leaderboard/user/5 \
  -H "Authorization: Bearer TOKEN"
```

---

## ⚠️ Error Responses

### Non-Premium User:
```json
{
  "success": false,
  "message": "Premium subscription required",
  "error": "Quiz exams are premium-only. Please upgrade your subscription."
}
```

### Already Attempted:
```json
{
  "success": false,
  "message": "Quiz already attempted",
  "error": "You can only attempt each quiz once."
}
```

### Time Expired:
```json
{
  "success": true,
  "message": "Quiz auto-submitted (time expired)",
  "data": {
    "time_expired": true,
    "score": 45.00,
    "points_earned": 10
  }
}
```

---

## 🔐 Middleware

### Premium Check:
```php
Route::middleware(['auth:sanctum', 'premium'])->group(function () {
    // All quiz routes require premium subscription
});
```

### Admin Check:
```php
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Analytics routes require admin role
});
```

---

## 📈 Next Steps

1. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

2. **Seed Quiz System:**
   ```bash
   php artisan db:seed --class=QuizSystemSeeder
   ```

3. **Test Endpoints:**
   - Start quiz attempt
   - Check time remaining
   - Submit answers
   - View leaderboard
   - Check user stats

4. **Verify Premium Access:**
   - Non-premium users should get 403
   - Premium users can access all features

---

## 📝 Summary

| Feature | Status |
|---------|--------|
| Premium-Only Quizzes | ✅ Implemented |
| 24-Minute Time Limit | ✅ Implemented |
| Single Attempt Rule | ✅ Implemented |
| Auto-Submit on Expiry | ✅ Implemented |
| Daily Leaderboard | ✅ Implemented |
| Weekly Leaderboard | ✅ Implemented |
| Monthly Leaderboard | ✅ Implemented |
| User Analytics | ✅ Implemented |
| System Analytics | ✅ Implemented |
| Quiz Categories Only | ✅ Implemented |
| Non-Quiz Cleanup | ✅ Implemented |

---

*Document Version: 1.0*  
*Last Updated: April 15, 2026*  
*Author: Cascade AI Assistant*
