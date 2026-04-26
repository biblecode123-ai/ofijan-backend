<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$admin = \App\Models\User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();
if ($admin) {
    echo "Admin found: {$admin->email} (ID: {$admin->id}, Role ID: {$admin->role_id})\n";
} else {
    echo "Admin NOT found\n";
    $first = \App\Models\User::first();
    if ($first) {
        echo "First user in DB: {$first->email} (ID: {$first->id}, Role ID: {$first->role_id})\n";
        $role = $first->role;
        echo "Role slug: " . ($role->slug ?? 'NULL') . "\n";
    } else {
        echo "No users in DB\n";
    }
}
