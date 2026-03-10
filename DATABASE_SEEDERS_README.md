# Database Seeders Documentation

## Overview
This document provides comprehensive information about all database seeders created for the Laravel application. All seeders are designed to respect table relationships and create realistic test data.

## Created Seeders

### 1. UserSeeder
- **Purpose**: Creates admin and student users
- **Tables**: `users`
- **Relationships**: Reference point for all other seeders
- **Sample Data**: Admin users, student users with proper roles

### 2. ExamCategorySeeder
- **Purpose**: Creates exam categories
- **Tables**: `exam_categories`
- **Sample Data**: Mathematics, Science, Computer Science, Languages, History, General Knowledge

### 3. TopicSeeder
- **Purpose**: Creates study topics with metadata
- **Tables**: `topics`
- **Relationships**: Belongs to `exam_categories`, has many `questions`
- **Sample Data**: Algebra Basics, Calculus, Web Development, Physics Fundamentals, English Grammar

### 4. ScholarshipTypeSeeder
- **Purpose**: Creates scholarship types with eligibility criteria
- **Tables**: `scholarship_types`
- **Sample Data**: Academic, Athletic, Need-Based, International, STEM scholarships

### 5. ScholarshipSeeder
- **Purpose**: Creates scholarship records
- **Tables**: `scholarships`
- **Relationships**: Belongs to `scholarship_types`
- **Sample Data**: Multiple scholarships per type with amounts, deadlines, requirements

### 6. QuestionSeeder
- **Purpose**: Creates questions of various types
- **Tables**: `questions`
- **Relationships**: Belongs to `topics`, created by `users`
- **Sample Data**: Multiple choice, true/false, essay, short answer questions

### 7. QuestionOptionSeeder
- **Purpose**: Creates options for multiple choice questions
- **Tables**: `question_options`
- **Relationships**: Belongs to `questions`
- **Sample Data**: 4 options per question with correct/incorrect flags

### 8. ExamSeeder
- **Purpose**: Creates examination records
- **Tables**: `exams`
- **Relationships**: Belongs to `exam_categories`
- **Sample Data**: Mathematics Final Exam, Science Midterm, etc.

### 9. ExamQuestionSeeder
- **Purpose**: Links questions to exams
- **Tables**: `exam_questions`
- **Relationships**: Belongs to `exams` and `questions`
- **Sample Data**: 10 questions per exam with order and points

### 10. ExamAttemptSeeder
- **Purpose**: Creates student exam attempts
- **Tables**: `exam_attempts`
- **Relationships**: Belongs to `students` and `exams`
- **Sample Data**: Student attempts with scores, completion status

### 11. DailyQuizSeeder
- **Purpose**: Creates daily quiz records
- **Tables**: `daily_quizzes`
- **Relationships**: Belongs to `topics`
- **Sample Data**: Daily practice quizzes with time limits

### 12. DailyQuizQuestionSeeder
- **Purpose**: Links questions to daily quizzes
- **Tables**: `daily_quiz_questions`
- **Relationships**: Belongs to `daily_quizzes` and `questions`

### 13. DailyQuizAnswerSeeder
- **Purpose**: Creates student answers to daily quizzes
- **Tables**: `daily_quiz_answers`
- **Relationships**: Belongs to `students` and `daily_quiz_questions`

### 14. StudentActivityLogSeeder
- **Purpose**: Creates student activity tracking
- **Tables**: `student_activity_logs`
- **Relationships**: Belongs to `students`
- **Sample Data**: Login, logout, quiz activities, study sessions

### 15. StudentAnswerSeeder
- **Purpose**: Creates student answers to questions
- **Tables**: `student_answers`
- **Relationships**: Belongs to `students`, `questions`, `exam_attempts`
- **Sample Data**: Answers with confidence levels and time taken

### 16. StudentExamPreferenceSeeder
- **Purpose**: Creates student exam preferences
- **Tables**: `student_exam_preferences`
- **Relationships**: Belongs to `students` and `exam_categories`
- **Sample Data**: Preferred difficulty, time limits, notification settings

### 17. StudentScholarshipPreferenceSeeder
- **Purpose**: Creates student scholarship preferences
- **Tables**: `student_scholarship_preferences`
- **Relationships**: Belongs to `students` and `scholarship_types`
- **Sample Data**: Preferred amounts, deadlines, notification settings

### 18. TelegramCampaignSeeder
- **Purpose**: Creates Telegram marketing campaigns
- **Tables**: `telegram_campaigns`
- **Relationships**: Created by `users`
- **Sample Data**: Announcements, promotions, scholarship alerts

### 19. TelegramScholarshipNotificationSeeder
- **Purpose**: Creates scholarship notifications
- **Tables**: `telegram_scholarship_notifications`
- **Relationships**: Belongs to `scholarships` and `students`
- **Sample Data**: New scholarship alerts, deadline reminders

### 20. AdSeeder
- **Purpose**: Creates advertisement records
- **Tables**: `ads`
- **Sample Data**: Banner ads, popups, sidebars with tracking

### 21. LeaderboardSeeder
- **Purpose**: Creates leaderboard entries
- **Tables**: `leaderboards`
- **Relationships**: Belongs to `students`
- **Sample Data**: Rankings by category, score tracking

### 22. FeedbackSeeder
- **Purpose**: Creates user feedback records
- **Tables**: `feedback`
- **Relationships**: Belongs to `users`
- **Sample Data**: Bug reports, feature requests, general feedback

## How to Run Seeders

### Run All Seeders
```bash
php artisan db:seed
```

### Run Specific Seeder
```bash
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=TopicSeeder
php artisan db:seed --class=ScholarshipSeeder
```

### Run Seeders with Fresh Database
```bash
php artisan migrate:fresh --seed
```

### Run Seeders in Production (with confirmation)
```bash
php artisan db:seed --force
```

## Seeder Dependencies

The seeders are ordered in `DatabaseSeeder.php` to respect dependencies:

1. **Base Tables**: UserSeeder, ExamCategorySeeder, ScholarshipTypeSeeder
2. **Content Tables**: TopicSeeder, ScholarshipSeeder, QuestionSeeder
3. **Relationship Tables**: All other seeders
4. **Activity Tables**: StudentActivityLogSeeder, StudentAnswerSeeder, etc.

## Data Characteristics

### Realistic Data
- Random but meaningful values
- Proper date ranges (past/present/future)
- Appropriate score ranges (60-95% for exam scores)
- Realistic time limits and durations

### Relationship Integrity
- Foreign keys properly referenced
- Parent records created before children
- Orphaned records avoided

### Diversity
- Multiple difficulty levels
- Various question types
- Different user roles and preferences
- Mixed statuses (active/inactive, pending/completed)

## Testing with Seeders

After running seeders, you can test the APIs:

```bash
# Start the server
php artisan serve

# Test authentication
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@test.com","password":"password123"}'
```

## Customization

### Modify Data Volume
Change the loop counts in seeders to generate more/fewer records:
```php
// In TopicSeeder
foreach ($categories as $category) {
    for ($i = 1; $i <= 10; $i++) { // Change 10 to desired number
        // Create topic
    }
}
```

### Add New Data Types
Extend existing seeders or create new ones following the same pattern:
```php
// Create new seeder
php artisan make:seeder NewTableSeeder

// Add to DatabaseSeeder.php
$this->call([
    // ... existing seeders
    NewTableSeeder::class,
]);
```

## Troubleshooting

### Common Issues
1. **Foreign Key Constraints**: Ensure parent seeders run before children
2. **Duplicate Records**: Use `firstOrCreate()` to avoid duplicates
3. **Missing Dependencies**: Check that required models exist

### Debug Mode
Add debugging output to seeders:
```php
public function run()
{
    echo "Seeding Topics...\n";
    // Your seeding logic
    echo "Topics seeded successfully!\n";
}
```

## Performance Considerations

- Batch inserts used for large datasets (array_chunk)
- Memory-efficient processing for thousands of records
- Proper indexing recommended for foreign keys

## Security Notes

- Seeders create test data only
- Passwords are simple for testing (change in production)
- No sensitive real data included
