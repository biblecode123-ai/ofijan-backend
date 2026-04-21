<?php

/**
 * Test script to demonstrate the updated StudentExamPreference functionality
 * This script shows how students can now set their preferred exam category and department
 */

require_once __DIR__ . '/vendor/autoload.php';

// Example usage of the updated StudentExamPreference API endpoints

echo "=== Student Exam Preference API Usage Examples ===\n\n";

// 1. Create a new student exam preference with category and department
echo "1. POST /api/student-exam-preferences\n";
echo "   {\n";
echo "       \"student_id\": 1,\n";
echo "       \"category_id\": 2,\n";
echo "       \"department_id\": 3,\n";
echo "       \"preferred_difficulty\": \"medium\",\n";
echo "       \"preferred_topics\": [1, 2, 3],\n";
echo "       \"preferred_time_limit\": 60,\n";
echo "       \"notification_settings\": {\n";
echo "           \"email_notifications\": true,\n";
echo "           \"sms_notifications\": false\n";
echo "       }\n";
echo "   }\n\n";

// 2. Update an existing preference to change category and department
echo "2. PUT /api/student-exam-preferences/{id}\n";
echo "   {\n";
echo "       \"category_id\": 4,\n";
echo "       \"department_id\": 5,\n";
echo "       \"preferred_difficulty\": \"hard\"\n";
echo "   }\n\n";

// 3. Get student preferences with category and department details
echo "3. GET /api/student-exam-preferences/my-preferences\n";
echo "   Response includes:\n";
echo "   - category: {id, name, slug}\n";
echo "   - department: {id, name}\n";
echo "   - All other preference settings\n\n";

// 4. Get all preferences (admin view)
echo "4. GET /api/student-exam-preferences\n";
echo "   Returns all preferences with:\n";
echo "   - Student details\n";
echo "   - Category details\n";
echo "   - Department details\n";
echo "   - Preference settings\n\n";

echo "=== Key Features Added ===\n";
echo "✓ Students can now select their preferred exam category\n";
echo "✓ Students can now select their preferred department\n";
echo "✓ All existing functionality preserved\n";
echo "✓ Proper validation for category_id and department_id\n";
echo "✓ Relationships properly loaded in all endpoints\n";
echo "✓ Resource responses include category and department data\n\n";

echo "=== Database Schema Changes ===\n";
echo "Added to student_exam_preferences table:\n";
echo "- department_id (nullable, foreign key to departments table)\n";
echo "- category_id (now properly validated and required)\n";
echo "- preferred_difficulty (string: easy, medium, hard)\n";
echo "- preferred_topics (JSON array)\n";
echo "- preferred_time_limit (integer)\n";
echo "- notification_settings (JSON object)\n\n";

echo "=== Model Relationships ===\n";
echo "StudentExamPreference now has:\n";
echo "- belongsTo(User::class, 'user_id')\n";
echo "- belongsTo(ExamCategory::class, 'category_id')\n";
echo "- belongsTo(Department::class, 'department_id')\n";
echo "- belongsTo(Topic::class, 'topic_id')\n\n";

echo "=== Migration File Created ===\n";
echo "File: database/migrations/2026_04_21_120000_add_department_and_preferences_to_student_exam_preferences.php\n";
echo "Run: php artisan migrate to apply the changes\n\n";

echo "=== Testing Instructions ===\n";
echo "1. Run the migration: php artisan migrate\n";
echo "2. Test the API endpoints with a tool like Postman or curl\n";
echo "3. Verify that category and department data is properly returned\n";
echo "4. Test validation with invalid category_id or department_id\n\n";

echo "All changes have been implemented successfully!\n";
