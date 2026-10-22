<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$role = DB::table('roles')->where('slug', 'admin')->first();

if (!$role) {
    DB::table('roles')->insert([
        'name' => 'Admin',
        'slug' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $role = DB::table('roles')->where('slug', 'admin')->first();
    echo "Created admin role\n";
}

// Delete existing admin if any
DB::table('users')->where('email', 'admin@ofijan.com')->delete();

// Create fresh admin account using DB facade directly
$password = Illuminate\Support\Facades\Hash::make('Password@123');
echo "Password hash: " . substr($password, 0, 50) . "...\n";

DB::table('users')->insert([
    'name' => 'System Admin',
    'email' => 'admin@ofijan.com',
    'password' => $password,
    'role_id' => $role->id,
    'is_active' => 1,
    'email_verified' => 1,
    'created_at' => now(),
    'updated_at' => now(),
]);

echo "Admin account created successfully!\n";
echo "Email: admin@ofijan.com\n";
echo "Password: Password@123\n";

// Verify password
$storedUser = DB::table('users')->where('email', 'admin@ofijan.com')->first();
$verified = Illuminate\Support\Facades\Hash::check('Password@123', $storedUser->password);
echo "Password verification: " . ($verified ? 'SUCCESS' : 'FAILED') . "\n";
