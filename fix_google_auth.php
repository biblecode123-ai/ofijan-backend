<?php

$file = __DIR__ . '/app/Http/Controllers/GoogleAuthController.php';
$content = file_get_contents($file);

// The block appears twice – remove both occurrences
$search = <<<'BLOCK'

        // Assign student role via new roles relationship
        if (class_exists(\App\Models\Role::class)) {
            $studentRole = \App\Models\Role::where('slug', 'student')->first();
            if ($studentRole) {
                $user->roles()->sync([$studentRole->id]);
            }
        }
BLOCK;

$replace = "\n        // Role is already set to 'student' via the 'role' column in User::create() above.";

$new = str_replace($search, $replace, $content, $count);

if ($count === 0) {
    echo "WARNING: pattern not found – checking with normalised line-endings...\n";
    // Try with \r\n normalised to \n
    $content_unix = str_replace("\r\n", "\n", $content);
    $new_unix = str_replace($search, $replace, $content_unix, $count);
    if ($count === 0) {
        echo "ERROR: still not found. Aborting.\n";
        exit(1);
    }
    // Write back with original line-endings
    $new = str_replace("\n", "\r\n", $new_unix);
}

file_put_contents($file, $new);
echo "Done. Replaced {$count} occurrence(s).\n";
