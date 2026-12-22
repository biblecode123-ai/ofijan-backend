<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Study Plan Calendar Timezone
    |--------------------------------------------------------------------------
    |
    | Study plan dates are calendar dates tied to students' local study days.
    | Keep this configurable without changing Laravel's global UTC timezone.
    |
    */
    'timezone' => env('STUDY_PLAN_TIMEZONE', 'Africa/Addis_Ababa'),
];
