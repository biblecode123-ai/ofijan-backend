<?php

return [
    // Keep this aligned with the GAT category used by the public frontend.
    // Override per environment if category IDs differ between installations.
    'gat_category_id' => (int) env('OFIJAN_GAT_CATEGORY_ID', 7),
];
