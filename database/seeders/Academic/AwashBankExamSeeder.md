# Awash Bank Job Entrance Exam - Database Seeder

## Overview
This seeder creates the "Awash Bank Job Entrance Test for the Direct Sales Representative/Customer Service Officer I" exam with 17 multiple-choice questions covering customer service, sales, and business fundamentals.

## Files Created

### 1. `database/seeders/Academic/AwashBankExamSeeder.php`
- Laravel seeder class that creates the exam, category, topic, questions, and options
- Follows the existing database structure and patterns
- Uses `updateOrCreate` to allow re-running without duplication

### 2. `questionseeder.txt` (Updated)
- Updated to reflect the correct exam name: "Awash Bank Job Entrance Test for the Direct Sales Representative/Customer Service Officer I"
- Exam category: "Job Exam"

## Database Tables Used

### Exams Table
- **exam_title**: "Awash Bank Job Entrance Test for the Direct Sales Representative/Customer Service Officer I"
- **category_id**: 6 (Job Exam category)
- **exam_type**: normal
- **total_time**: 60 minutes
- **points_per_question**: 1

### Exam Categories Table
- Uses existing Job Exam category (id=6)
- If not present, creates it with standard settings

### Topics Table
- **topic_name**: "Customer Service & Sales"
- **description**: "Customer service, sales, and business fundamentals"

### Questions Table
- 17 questions of type "multiple_choice"
- Each question includes:
  - question_text: The question itself
  - explanation: Detailed explanation of the correct answer
  - approved: true
  - points: 1

### Question Options Table
- 4 options per question
- 1 correct answer per question
- 3 incorrect distractors

## Questions Summary

1. **Competition Result** - About innovation and new product development
2. **Customer Service** - Resolving problems vs other options
3. **Business Policies** - Nature of the business as determining factor
4. **Complaints** - Viewing complaints as opportunities
5. **Wants Categories** - Economic vs unlimited wants
6. **Current Liabilities** - Employees' salaries as short-term obligation
7. **Factual Information** - Verifiable data (sales increased 12%)
8. **Dishonest Customers** - Remaining objective
9. **Problem Solving** - Quick action prevents escalation
10. **Admitting Mistakes** - Overcoming embarrassment
11. **Empathy** - Self-awareness and understanding
12. **Negotiations** - Active listening builds trust
13. **Price at Max Production** - Economics (Q = 50 - P)
14. **Revenue per Unit** - Math calculation ($13,650 ÷ 4,200)
15. **Marketing Mix** - Place = distribution channel
16. **Simple Interest** - Calculation ($35,000 × 1.035)

## Running the Seeder

### Option 1: Run Specific Seeder
```bash
php artisan db:seed --class=AwashBankExamSeeder
```

### Option 2: Add to DatabaseSeeder
Add to `database/seeders/DatabaseSeeder.php`:
```php
$this->call(AwashBankExamSeeder::class);
```

Then run:
```bash
php artisan db:seed
```

### Option 3: Run All Academic Seeders
```bash
php artisan db:seed --class=AcademicSeeder
```

## Re-running the Seeder

The seeder uses `updateOrCreate` methods, so it can be run multiple times without creating duplicate records:
- Existing exam will be updated, not duplicated
- Questions are deleted and recreated for the exam
- Category and topic are created only if they don't exist

## Data Validation

All questions include:
- Clear, unambiguous question text
- One correct answer
- Three plausible incorrect options (distractors)
- Detailed explanations for learning purposes

The exam covers key competencies for Direct Sales Representative and Customer Service Officer roles:
- Customer service principles
- Sales and marketing fundamentals
- Business mathematics
- Problem-solving skills
- Communication and empathy
- Financial literacy basics

## Integration with Existing System

This seeder integrates seamlessly with the existing Laravel application:
- Uses existing models (Exam, ExamCategory, Question, QuestionOption, Topic)
- Follows same database structure and conventions
- Compatible with the exam-taking system
- Supports explanations for study mode
- Ready for encryption if needed for real exams

## Notes

- Exam ID `5001` is used to avoid conflicts with existing exams
- Category ID `6` corresponds to the Job Exam category
- All questions are approved by default (approved = true)
- Questions are ordered logically from soft skills to calculations
- Total exam time: 60 minutes (1 minute per question average)
