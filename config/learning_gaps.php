<?php

return [
    'minimum_detection_questions' => (int) env('LEARNING_GAP_MIN_QUESTIONS', 5),
    'weak_accuracy_threshold' => (float) env('LEARNING_GAP_WEAK_ACCURACY', 60),
    'practice_questions_required' => (int) env('LEARNING_GAP_PRACTICE_QUESTIONS', 5),
    'fixed_accuracy_threshold' => (float) env('LEARNING_GAP_FIXED_ACCURACY', 80),
    'confirmation_delay_days' => (int) env('LEARNING_GAP_CONFIRMATION_DAYS', 7),
];
