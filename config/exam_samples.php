<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Exams whose public sample is held back
    |--------------------------------------------------------------------------
    |
    | Exams found to have wrong content. Their questions and answers are not
    | shown on public pages until someone corrects them. This hides the public
    | sample only: it does not change the exam, its questions or who can take it.
    |
    | Set EXAM_SAMPLES_WITHHELD (comma-separated exam IDs) to replace this list
    | without a release, then run `php artisan config:cache`.
    |
    | 4: Networking Model exam. Marketing questions with networking options
    |    (checked on the live site, 2026-12-27).
    |
    */
    'withheld_exam_ids' => array_values(array_unique(array_filter(array_map(
        'intval',
        explode(',', (string) env('EXAM_SAMPLES_WITHHELD', '4'))
    )))),
];
