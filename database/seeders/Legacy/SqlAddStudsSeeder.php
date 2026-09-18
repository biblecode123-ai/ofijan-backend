<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SqlAddStudsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $studentRole = Role::where('slug', 'student')->first();
        if (!$studentRole) {
            $this->command->error("Student role not found. Please run RoleSeeder first.");
            return;
        }

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'add_studs' => function (array $data) use ($studentRole) {
                // Ensure email is valid (Old system used registration number in email field)
                $regNumber = $data['email'] ?? $data['name'];
                $cleanReg = preg_replace('/[^a-zA-Z0-9]/', '', $regNumber);
                $dummyEmail = strtolower($cleanReg) . '_' . $data['id'] . '@ofijan.com';

                User::withTrashed()->updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'name' => $data['name'] ?? 'Unknown Student',
                        'email' => $dummyEmail,
                        'password' => $data['password'] ?? Hash::make('password'),
                        'role_id' => $studentRole->id,
                        'is_active' => true,
                        // dept_id is ignored for now as it needs a mapping to the new department table
                        'created_at' => $data['created_at'] ?? now(),
                        'updated_at' => $data['updated_at'] ?? now(),
                        'deleted_at' => $data['deleted_at'] ?? null,
                    ]
                );
            }
        ]);

        $this->command->info("AddStuds (Students) migrated successfully!");
    }
}
