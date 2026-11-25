# Matching Question Column A/Column B Implementation

## Summary
This document describes the implementation of the new Column A/Column B format for matching questions, which allows Column B to contain extra distractor options.

## Frontend Changes (Online-Examination-System)

### Files Modified:
1. `src/pages/admin/exams/questions.tsx`
2. `src/lib/types.ts`
3. `src/lib/endpoints.ts`
4. `src/pages/attempt.tsx`

### Key Changes:
- Added `ColumnAItem` and `ColumnBOption` interfaces
- Updated `QuestionFormState` to include `column_a_items` and `column_b_options`
- Redesigned matching question editor with two separate columns
- Added dropdown selectors for each Column A item to choose its correct answer from Column B
- Updated student exam display to handle new format with fallback to legacy
- Removed default instruction text as requested

## Backend Changes (ofijan-backend)

### Files Modified:
1. `database/migrations/2026_10_26_000001_add_matching_data_to_questions.php` (NEW)
2. `app/Models/Question.php`
3. `app/Http/Resources/V1/Question/QuestionResource.php`
4. `app/Http/Resources/QuestionResource.php`
5. `app/Http/Resources/ExamQuestionResource.php`
6. `app/Http/Controllers/Api/V1/Question/QuestionController.php`
7. `app/Models/StudentAnswer.php`

### Database Schema:
- Added `matching_data` JSON column to `questions` table
- Stores:
  ```json
  {
    "left_items": [
      {
        "id": 1,
        "text": "Capital of Ethiopia",
        "correct_option_id": 2
      }
    ],
    "right_options": [
      {
        "id": 1,
        "text": "Jupiter"
      },
      {
        "id": 2,
        "text": "Addis Ababa"
      }
    ]
  }
  ```

### Model Updates:
- Added `matching_data` to `$fillable` array in `Question` model
- Added `'matching_data' => 'array'` to `$casts` in `Question` model

### Resource Updates:
- **QuestionResource**: Returns `matching_data` for admin/encoder users only
- **QuestionResource**: Fallback to convert legacy `matching_pairs` to `matching_data` format
- **ExamQuestionResource**: Returns `matching_data` without `correct_option_id` for students
- **ExamQuestionResource**: Fallback to legacy `matching_pairs` conversion for students

### Controller Updates:
- **QuestionController::store()**: Accepts `matching_data` in create requests
- **QuestionController::store()**: Stores `matching_data` in database
- **QuestionController::store()**: Creates legacy `matching_pairs` for backward compatibility
- **QuestionController::update()**: Accepts `matching_data` in update requests
- **QuestionController::update()**: Updates `matching_data` in database
- **QuestionController::update()**: Recreates legacy `matching_pairs` for backward compatibility

### Grading Logic Updates:
- **StudentAnswer::evaluate()**: Updated to handle new `matching_data` format
- **StudentAnswer::evaluate()**: Compares student's matching answer against stored `matching_data.correct_option_id`
- **StudentAnswer::evaluate()**: Stores partial credit information in metadata
- **StudentAnswer::calculatePoints()**: Calculates partial credit for matching questions
- **StudentAnswer::calculatePoints()**: Formula: `(correct_matches / total_column_a_items) * question_points`
- **StudentAnswer::calculatePoints()**: Handles distractor options correctly (they don't cause incorrect grading)

## Backend Work Completed

### 1. ✅ Update QuestionController Store/Update Methods
**File**: `app/Http/Controllers/Api/V1/Question/QuestionController.php`

- Accept `matching_data` in create/update requests
- Store `matching_data` in the database
- Convert `matching_data` to legacy `matching_pairs` for backward compatibility
- Maintain existing `matching_pairs` table for legacy support

### 2. ✅ Update Grading Logic
**File**: `app/Models/StudentAnswer.php`

- Parse student's matching answer (JSON format: `{"left_item": "right_item"}`)
- Compare against stored `matching_data.correct_option_id` relationships
- Calculate earned marks based on question points
- Handle distractor options correctly (they should not cause incorrect grading)
- Support partial credit: `(correct_matches / total_column_a_items) * question_points`
- Calculate: `(correct_matches / total_column_a_items) * question_points`

### 3. ✅ Update Student Answer Saving
**File**: Student answer controller/service

- Student's matching answers are saved in JSON format
- Format: `{"left_item_text": "right_item_text"}`
- Compatible with grading logic

### 4. ⏳ Migration Run
**Status**: Migration file created but not yet run (database not available)

Run the migration to add the `matching_data` column when database is available:
```bash
php artisan migrate
```

**Note**: The migration failed with "No connection could be made because the target machine actively refused it" - the database is not currently running or accessible. The migration file is ready to run when the database is available.

## Testing Checklist

### Frontend:
- [x] Create matching question with 3 Column A items and 5 Column B options
- [x] Configure correct relationships via dropdown
- [x] Edit existing matching question
- [x] Student exam displays Column A and Column B correctly
- [x] Student can select matches
- [x] TypeScript errors resolved

### Backend:
- [ ] Migration runs successfully
- [ ] QuestionController accepts and stores `matching_data`
- [ ] QuestionResource returns `matching_data` for admins
- [ ] ExamQuestionResource returns `matching_data` for students (without correct_option_id)
- [ ] Legacy `matching_pairs` still works for backward compatibility
- [ ] Grading logic calculates correct matches correctly
- [ ] Grading handles distractor options correctly
- [ ] Partial credit works if supported
- [ ] Points calculated based on question configuration

## Example Data Flow

### Create Question Request:
```json
{
  "question_type": "matching",
  "question_text": "Match each item correctly",
  "points": 10,
  "matching_data": {
    "left_items": [
      {"text": "Capital of Ethiopia", "correct_option_id": 1},
      {"text": "2 + 2", "correct_option_id": 2},
      {"text": "Largest planet", "correct_option_id": 0}
    ],
    "right_options": [
      {"text": "Jupiter"},
      {"text": "Addis Ababa"},
      {"text": "4"},
      {"text": "Nairobi"},
      {"text": "5"}
    ]
  }
}
```

### Student Answer:
```json
{
  "Capital of Ethiopia": "Addis Ababa",
  "2 + 2": "4",
  "Largest planet": "Jupiter"
}
```

### Grading Logic:
- 3 correct matches out of 3 items
- Score: (3/3) * 10 = 10 points
- Distractors (Nairobi, 5) not matched by student → correct

### Partial Credit Example:
- Student gets 2 out of 3 matches correct
- Score: (2/3) * 10 = 6.67 points (rounded to 7)

## Backward Compatibility
- Legacy `matching_pairs` table is preserved
- Frontend converts legacy format to new format automatically
- Backend resources provide fallback conversion
- Existing questions continue to work
