<?php
// Validate all seeders in database/seeders/Refactored
// to ensure that each insertOrIgnore call uses consistent keys for all rows.

$dir = __DIR__ . '/database/seeders/Refactored';
$files = glob($dir . '/*.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    if (!str_contains($content, 'insertOrIgnore')) continue;

    echo "Checking $file...\n";
    
    // This is a naive check but can help find obvious issues
    // We look for arrays passed to insertOrIgnore
    // Since we can't easily parse PHP with regex for this, we'll use a safer approach:
    // We look for the start of an array [ and end ] before the next insertOrIgnore
    
    // Actually, I'll just look for mismatches in column count within parts.
    // If I see 'is_premium' in one line but not another within the same function, it's a red flag.
    
    $parts = explode('private function seedPart', $content);
    foreach ($parts as $idx => $part) {
        if ($idx == 0) continue; // Skip the class header
        
        $hasPremium = str_contains($part, "'is_premium'");
        $hasNoPremium = preg_match("/'email' => '.*?',\s+'password' => '.*?',\s+'role_id' =>/", $part) && !str_contains($part, "'is_premium'");
        
        // This is still very naive. 
        // A better way: Run each part in a sandbox or just check the first and last record of each part.
    }
}
echo "Done.\n";
