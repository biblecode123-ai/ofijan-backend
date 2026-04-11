# Quiz Countdown Timer Implementation

## Overview

This implementation adds time limits and countdown functionality to quiz exam categories (daily, weekly, monthly) in the Laravel backend.

## Features Implemented

### 1. Database Schema Changes

#### New Fields in `exam_categories` table:
- `time_limit_minutes` (integer, nullable) - Time limit in minutes for quiz categories
- `has_countdown` (boolean, default false) - Whether to show countdown timer  
- `countdown_type` (string, nullable) - Type: daily, weekly, monthly

#### New Quiz Categories:
- Daily Quiz (slug: `daily-quiz`) - 30 minutes time limit
- Weekly Quiz (slug: `weekly-quiz`) - 45 minutes time limit  
- Monthly Quiz (slug: `monthly-quiz`) - 60 minutes time limit

### 2. Model Enhancements

#### ExamCategory Model
- `isTimeLimitedQuiz()` - Checks if category is a time-limited quiz
- `hasCountdownEnabled()` - Checks if countdown is enabled
- `getNextEndTime()` - Gets next end time based on countdown type
- `getRemainingTimeSeconds()` - Gets remaining time in seconds
- `getFormattedRemainingTime()` - Gets formatted HH:MM:SS display time

#### Exam Model
- `isTimeLimitedQuiz()` - Delegates to category method
- `getEffectiveTimeLimit()` - Gets exam or category time limit
- `hasCountdownEnabled()` - Delegates to category method
- `getRemainingTimeSeconds()` - Gets countdown remaining time
- `isTimeExpired()` - Checks if quiz time has expired

### 3. API Enhancements

#### ExamResource
Includes new fields for frontend consumption:
- `is_time_limited_quiz` - Boolean flag
- `effective_time_limit` - Time limit in minutes
- `has_countdown` - Countdown enabled flag
- `remaining_time_seconds` - Remaining countdown time
- `is_time_expired` - Expired status
- `category` - Enhanced with countdown info:
  - `time_limit_minutes`
  - `has_countdown`
  - `countdown_type`
  - `next_end_time`
  - `formatted_remaining_time`

#### ExamAttemptController::startExam()
Enhanced to:
- Validate time expiration before starting quiz
- Return countdown information with exam start response
- Log time limit metadata to activity logs
- Prevent starting expired quizzes

### 4. Countdown Logic

#### Time Periods
- **Daily**: Ends at end of current day (23:59:59)
- **Weekly**: Ends at end of current week (Sunday 23:59:59)
- **Monthly**: Ends at end of current month (last day 23:59:59)

#### Time Limits
- **Daily Quiz**: 30 minutes
- **Weekly Quiz**: 45 minutes
- **Monthly Quiz**: 60 minutes

## API Usage Examples

### Get Exams with Countdown Info
```http
GET /api/exams?include=category
```

Response includes countdown information for time-limited quizzes.

### Start Exam with Time Validation
```http
POST /api/exam-attempts/start
{
  "student_id": 123,
  "exam_id": 456
}
```

Response for time-limited quiz:
```json
{
  "attempt": { ... },
  "exam": {
    "id": 456,
    "title": "Daily Quiz - Math",
    "effective_time_limit": 30,
    "is_time_limited_quiz": true,
    "has_countdown": true,
    "remaining_time_seconds": 1800,
    "next_end_time": "2026-04-11T23:59:59Z",
    "formatted_remaining_time": "00:30:00"
  }
}
```

### Expired Quiz Response
If quiz time has expired:
```json
{
  "message": "This quiz has expired. The time limit has been reached.",
  "exam": {
    "id": 456,
    "title": "Daily Quiz - Math",
    "category": "Daily Quiz",
    "countdown_type": "daily",
    "next_end_time": "2026-04-11T23:59:59Z"
  }
}
```

## Frontend Integration

### Countdown Display
1. Check `is_time_limited_quiz` and `has_countdown` flags
2. Use `remaining_time_seconds` for countdown timer
3. Display `formatted_remaining_time` for user-friendly format
4. Update timer every second using remaining seconds

### Time Expiration Handling
1. Monitor `is_time_expired` flag
2. Show expiration message when `remaining_time_seconds` <= 0
3. Prevent exam submission for expired quizzes

## Database Setup

### Run Migration
```bash
php artisan migrate
```

### Seed Time Limits
```bash
php artisan db:seed --class=QuizTimeLimitSeeder
```

## Security Considerations

1. **Time Validation**: Server validates time expiration on exam start
2. **Consistent Time**: All time calculations use server timezone
3. **Activity Logging**: All time limit events are logged for audit
4. **Prevention**: Expired quizzes cannot be started

## Performance Notes

1. **Efficient Queries**: Countdown calculations use Carbon for optimal performance
2. **Lazy Loading**: Time data only loaded when needed
3. **Minimal Overhead**: Non-quiz categories unaffected by new logic

## Future Enhancements

1. **Real-time Updates**: WebSocket integration for live countdown
2. **Pause/Resume**: Ability to pause countdown during breaks
3. **Time Extensions**: Admin ability to extend quiz time
4. **Time Bonuses**: Extra time for special accommodations
