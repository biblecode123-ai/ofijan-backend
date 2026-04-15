# Database Relationship Constraints

## Overview

This document explains the database relationship constraints enforced in the Ofijan backend to ensure data integrity between Topics, Questions, and Exams.

## Enforced Rules

### 1. Each Question MUST Belong to an Exam
- **Database Level**: `exam_id` is NOT NULL with FOREIGN KEY constraint
- **Foreign Key**: `questions.exam_id` → `exams.id`
- **On Delete**: CASCADE (deleting an exam deletes all its questions)
- **Application Level**: QuestionObserver validates exam_id is present on create/update

### 2. Each Question MUST Belong to a Topic
- **Database Level**: `topic_id` is NOT NULL with FOREIGN KEY constraint
- **Foreign Key**: `questions.topic_id` → `topics.id`
- **On Delete**: CASCADE (deleting a topic deletes all its questions)
- **Application Level**: QuestionObserver validates topic_id is present on create/update

### 3. Each Topic Should Have At Least One Question
- **Note**: This is enforced at the application level via observers and validation rules
- **Validation Rule**: `TopicHasQuestions` can be used in form requests
- **Warning**: When deleting the last question of a topic, a log warning is generated

## Migration Changes

### Updated Files

#### 1. `2026_03_09_082222_create_questions_table.php`
**Changes Made:**
- Added `exam_id` as NOT NULL foreign key
- Made `topic_id` NOT NULL (previously could be nullable)
- Added `order_number` with default 0
- Added `points` with default 1
- Added 'blank' to question_type enum

```php
Schema::create('questions', function (Blueprint $table) {
    $table->id();
    // Each question MUST belong to an exam (enforced by NOT NULL foreign key)
    $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
    // Each question MUST belong to a topic (enforced by NOT NULL foreign key)
    $table->foreignId('topic_id')->constrained('topics')->cascadeOnDelete();
    $table->text('question_text');
    $table->string('question_image')->nullable();
    $table->enum('question_type', ['multiple_choice','true_false','matching','essay','blank']);
    $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
    $table->boolean('approved')->default(false);
    $table->integer('order_number')->default(0);
    $table->integer('points')->nullable()->default(1);
    $table->timestamps();
});
```

### New Migration Files

#### 2. `2026_04_15_000001_enforce_topic_exam_relationships.php`
**Purpose**: Enforces constraints on existing databases
**Actions**:
1. Deletes orphaned questions (without exam_id or topic_id)
2. Modifies `exam_id` to NOT NULL with CASCADE
3. Modifies `topic_id` to NOT NULL with CASCADE
4. Ensures proper defaults on order_number

## Application-Level Validation

### Observers

#### TopicObserver (`app/Observers/TopicObserver.php`)
- **deleting**: Logs warning when attempting to delete a topic with questions
- **deleted**: Logs confirmation after topic deletion (questions cascade deleted)

#### QuestionObserver (`app/Observers/QuestionObserver.php`)
- **creating**: Validates exam_id and topic_id are present
- **created**: Logs successful question creation
- **updating**: Prevents removing exam_id or topic_id from existing questions
- **deleting**: Logs warning when deleting the last question of a topic
- **deleted**: Logs successful deletion

### Validation Rules

#### TopicHasQuestions (`app/Rules/TopicHasQuestions.php`)
Use this rule in form requests to validate that a topic has questions:

```php
use App\Rules\TopicHasQuestions;

$request->validate([
    'topic_id' => ['required', 'exists:topics,id', new TopicHasQuestions],
]);
```

## Registration

Observers are registered in `AppServiceProvider::boot()`:

```php
public function boot()
{
    Topic::observe(TopicObserver::class);
    Question::observe(QuestionObserver::class);
}
```

## Running Migrations

### For New Installations
```bash
php artisan migrate
```

### For Existing Databases
**WARNING**: The migration will DELETE orphaned questions (questions without an exam or topic).

```bash
# Review what will be affected (dry run concept)
php artisan migrate --pretend

# Run the migration
php artisan migrate

# Or run specific migration
php artisan migrate --path=database/migrations/2026_04_15_000001_enforce_topic_exam_relationships.php
```

### Rollback (Not Recommended for Production)
```bash
php artisan migrate:rollback --path=database/migrations/2026_04_15_000001_enforce_topic_exam_relationships.php
```

## Data Integrity Check

After running migrations, verify data integrity:

```sql
-- Check for orphaned questions (should return 0 rows)
SELECT COUNT(*) FROM questions WHERE exam_id IS NULL OR topic_id IS NULL;

-- Check topics with no questions (may be valid depending on business rules)
SELECT t.id, t.topic_name, COUNT(q.id) as question_count
FROM topics t
LEFT JOIN questions q ON t.id = q.topic_id
GROUP BY t.id, t.topic_name
HAVING question_count = 0;
```

## Business Logic Considerations

### Topic Creation
- Topics can be created without questions initially
- The "at least one question" rule applies to topics being used in exams
- Use `TopicHasQuestions` validation rule when assigning topics to exams

### Question Creation
- Questions MUST be created with both an exam and topic
- Questions cannot exist independently
- When an exam is deleted, all its questions are cascade deleted
- When a topic is deleted, all its questions are cascade deleted

### Exam Deletion Impact
- Deleting an exam will delete all associated questions (CASCADE)
- Questions may leave topics empty if they were the only questions in that topic

### Topic Deletion Impact
- Deleting a topic will delete all associated questions (CASCADE)
- This may affect exams that used those questions
- Consider reassigning questions before deleting a topic

## Troubleshooting

### Migration Fails with Foreign Key Errors
1. Check for orphaned records:
   ```sql
   SELECT id FROM questions WHERE exam_id IS NULL OR topic_id IS NULL;
   ```

2. Either delete orphans or assign them to valid exams/topics before migrating

### Cannot Delete Topic/Exam
- Check if there are dependent questions
- The database will prevent deletion violating foreign key constraints
- Application observers log these attempts

## API Validation Examples

### Creating a Question
```php
// In your controller or form request
$validated = $request->validate([
    'exam_id' => 'required|exists:exams,id',
    'topic_id' => 'required|exists:topics,id',
    'question_text' => 'required|string',
    'question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
    'order_number' => 'nullable|integer|min:0',
    'points' => 'nullable|integer|min:1',
]);
```

### Assigning Topic to Exam
```php
use App\Rules\TopicHasQuestions;

$validated = $request->validate([
    'topic_id' => ['required', 'exists:topics,id', new TopicHasQuestions],
]);
```

## Summary

The database now enforces:
- ✅ Every question belongs to an exam (NOT NULL foreign key)
- ✅ Every question belongs to a topic (NOT NULL foreign key)
- ✅ Cascading deletes maintain referential integrity
- ✅ Application-level validation prevents orphan records
- ✅ Observers log all relationship changes for audit purposes
