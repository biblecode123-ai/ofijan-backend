<?php

return [
    // A question receives a preliminary difficulty label after five unique
    // students have submitted a graded answer.
    'minimum_sample' => (int) env('QUESTION_DIFFICULTY_MINIMUM_SAMPLE', 5),

    // Thresholds apply to the Bayesian-smoothed percentage correct.
    'thresholds' => [
        'very_difficult_max' => (float) env('QUESTION_DIFFICULTY_VERY_DIFFICULT_MAX', 19),
        'difficult_max' => (float) env('QUESTION_DIFFICULTY_DIFFICULT_MAX', 39),
        'medium_max' => (float) env('QUESTION_DIFFICULTY_MEDIUM_MAX', 69),
    ],
];
