<?php
// Test script to debug the addQuestions endpoint
require_once 'vendor/autoload.php';

use Illuminate\Http\Request;
use App\Http\Controllers\TeacherExamController;

// Create a mock request
$requestData = [
    'questions' => [
        [
            'question_text' => 'Test question from debug script',
            'question_type' => 'multiple_choice',
            'topic_id' => 1,
            'explanation' => 'Test explanation',
            'points' => 1,
            'options' => [
                ['option_text' => 'Option 1', 'is_correct' => false],
                ['option_text' => 'Option 2', 'is_correct' => true],
                ['option_text' => 'Option 3', 'is_correct' => false],
                ['option_text' => 'Option 4', 'is_correct' => false]
            ]
        ]
    ]
];

// Mock request object
$request = new Request();
$request->merge($requestData);

// Create controller instance
$controller = new TeacherExamController();

echo "Testing TeacherExamController::addQuestions method...\n";
echo "Request data:\n";
echo json_encode($requestData, JSON_PRETTY_PRINT) . "\n\n";

try {
    // Test with exam ID 1 (make sure this exists in your database)
    $response = $controller->addQuestions($request, 1);
    echo "Response:\n";
    echo json_encode($response, JSON_PRETTY_PRINT) . "\n";
} catch (Exception $e) {
    echo "Error:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
