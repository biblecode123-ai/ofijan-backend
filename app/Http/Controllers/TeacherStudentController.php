<?php

namespace App\Http\Controllers;

use App\Models\TeacherStudent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherStudentController extends Controller
{
    /**
     * List students registered by the authenticated teacher.
     */
    public function index(Request $request)
    {
        $teacher = $request->user();

        $students = TeacherStudent::where('teacher_id', $teacher->id)
            // department_id is part of the select so the CMS can scope the
            // student assignment list to the exam's department.
            ->with(['student:id,name,email,phone_number,avatar,is_active,department_id', 'student.department:id,name'])
            ->join('users', 'users.id', '=', 'teacher_students.student_id')
            ->select('teacher_students.*')
            ->orderBy('users.name')
            ->paginate($request->get('per_page', 10));

        // Attach plan-derived flags (tutorial/premium) so the CMS can badge students
        $students->getCollection()->transform(function ($item) {
            $item->is_tutorial = $item->student ? $item->student->isTutorial() : false;
            $item->is_premium = $item->student ? $item->student->isPremium() : false;
            if ($item->student) {
                $item->student->is_tutorial = $item->is_tutorial;
                $item->student->is_premium = $item->is_premium;
            }
            return $item;
        });

        return response()->json($students);
    }

    /**
     * Register a single student and link to teacher.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:8|max:255',
            'phone_number' => 'nullable|string|max:20',
            // The CMS sends the department the teacher picked. Without it the
            // account can sign in but never OPEN an exam: CheckDepartmentAccess
            // answers DEPARTMENT_REQUIRED for every student with no department.
            'department_id' => 'nullable|integer|exists:departments,id',
        ]);

        $teacher = $request->user();
        if (! $teacher->department_id) {
            return response()->json(['message' => 'Your account must be assigned a department by an administrator before registering students.'], 403);
        }
        if (! empty($validated['department_id']) && (int) $validated['department_id'] !== (int) $teacher->department_id) {
            return response()->json(['message' => 'You may register students only in your assigned department.'], 403);
        }

        $temporaryPassword = $validated['password'] ?? Str::random(40);
        $result = DB::transaction(function () use ($validated, $teacher, $temporaryPassword) {
            $student = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($temporaryPassword),
                'role' => 'student',
                'phone_number' => $validated['phone_number'] ?? null,
                'department_id' => $teacher->department_id,
                'is_active' => true,
                // Teacher-created students must set their own password on first
                // login. The temporary value above is a throwaway; the real
                // credential is whatever the teacher supplied (or the default
                // if none was given).
                'must_change_password' => true,
                'password_set_at' => now(),
            ]);

            TeacherStudent::create([
                'teacher_id' => $teacher->id,
                'student_id' => $student->id,
            ]);

            return $student;
        });

        return response()->json([
            'message' => 'Student registered successfully',
            'student' => $result->only(['id', 'name', 'email', 'phone_number', 'department_id', 'is_active']),
            'temporary_password' => empty($validated['password']) ? $temporaryPassword : null,
        ], 201);
    }

    /**
     * Import students from CSV file or JSON array.
     *
     * CSV format: name,email,password,phone_number
     * JSON format: [{"name":"...", "email":"..."}, ...]
     */
    public function import(Request $request)
    {
        $teacher = $request->user();
        if (! $teacher->department_id) {
            return response()->json(['message' => 'Your account must be assigned a department by an administrator before importing students.'], 403);
        }

        // Handle CSV file upload
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'required|file|mimes:csv,txt|max:5120',
            ]);

            return $this->importFromCsv($request->file('file'), $teacher->id);
        }

        // Handle JSON array
        $validated = $request->validate([
            'students' => 'required|array|min:1|max:500',
            'students.*.name' => 'required|string|max:255',
            'students.*.email' => 'required|email',
            'students.*.password' => 'nullable|string|min:8|max:255',
            'students.*.phone_number' => 'nullable|string|max:20',
        ]);

        return $this->importFromArray($validated['students'], $teacher->id);
    }

    /**
     * Import students from a CSV file.
     */
    private function importFromCsv($file, $teacherId)
    {
        $path = $file->getRealPath();
        $handle = fopen($path, 'r');
        $imported = [];
        $skipped = [];
        $rowNumber = 0;
        $limitReached = false;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if ($rowNumber > 501) {
                $limitReached = true;
                break;
            }

            // Skip header row
            if ($rowNumber === 1 && strtolower(trim($row[0])) === 'name') {
                continue;
            }

            if (count($row) < 2) {
                $skipped[] = ['row' => $rowNumber, 'reason' => 'Insufficient columns'];
                continue;
            }

            $name = trim($row[0]);
            $email = trim($row[1]);
            $password = isset($row[2]) && !empty(trim($row[2])) ? trim($row[2]) : null;
            $phone = isset($row[3]) ? trim($row[3]) : null;

            if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped[] = ['row' => $rowNumber, 'email' => $email, 'reason' => 'Invalid name or email'];
                continue;
            }

            $result = $this->createStudentIfNotExists($name, $email, $password, $phone, $teacherId);

            if ($result['created']) {
                $imported[] = $result['student'];
            } else {
                $skipped[] = ['row' => $rowNumber, 'email' => $email, 'reason' => $result['reason']];
            }
        }

        fclose($handle);

        return response()->json([
            'message' => 'Import completed',
            'imported_count' => count($imported),
            'skipped_count' => count($skipped),
            'imported' => $imported,
            'skipped' => $skipped,
            'limit_reached' => $limitReached,
        ]);
    }

    /**
     * Import students from a JSON array.
     */
    private function importFromArray(array $students, $teacherId)
    {
        $imported = [];
        $skipped = [];

        foreach ($students as $index => $data) {
            $name = trim($data['name'] ?? '');
            $email = trim($data['email'] ?? '');
            $password = $data['password'] ?? null;
            $phone = $data['phone_number'] ?? null;

            if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped[] = ['index' => $index, 'email' => $email, 'reason' => 'Invalid name or email'];
                continue;
            }

            $result = $this->createStudentIfNotExists($name, $email, $password, $phone, $teacherId);

            if ($result['created']) {
                $imported[] = $result['student'];
            } else {
                $skipped[] = ['index' => $index, 'email' => $email, 'reason' => $result['reason']];
            }
        }

        return response()->json([
            'message' => 'Import completed',
            'imported_count' => count($imported),
            'skipped_count' => count($skipped),
            'imported' => $imported,
            'skipped' => $skipped,
        ]);
    }

    /**
     * Create a student user if email doesn't exist, and link to teacher.
     */
    private function createStudentIfNotExists($name, $email, $password, $phone, $teacherId)
    {
        $teacher = User::find($teacherId);
        if (! $teacher || ! $teacher->department_id) {
            return ['created' => false, 'reason' => 'Teacher must be assigned a department by an administrator'];
        }

        $existingUser = User::where('email', $email)->first();
        if ($existingUser) {
            $existingUser->loadMissing('role');

            if ($existingUser->role?->slug !== 'student' || ! $existingUser->is_active) {
                return ['created' => false, 'reason' => 'Email does not belong to an active student account'];
            }

            if ((int) $existingUser->department_id !== (int) $teacher->department_id) {
                return ['created' => false, 'reason' => 'Student belongs to a different department'];
            }

            $alreadyLinked = TeacherStudent::where('teacher_id', $teacherId)
                ->where('student_id', $existingUser->id)
                ->exists();

            if ($alreadyLinked) {
                return ['created' => false, 'reason' => 'Student already registered by this teacher'];
            }

            TeacherStudent::create([
                'teacher_id' => $teacherId,
                'student_id' => $existingUser->id,
            ]);

            return [
                'created' => true,
                'student' => $existingUser->only(['id', 'name', 'email', 'phone_number', 'is_active', 'department_id']),
            ];
        }

        if (is_string($password) && $password !== '' && strlen($password) < 8) {
            return ['created' => false, 'reason' => 'Temporary passwords must be at least 8 characters'];
        }

        $generatedPassword = ! is_string($password) || $password === '';
        $temporaryPassword = $generatedPassword ? Str::random(40) : $password;

        $student = DB::transaction(function () use ($name, $email, $temporaryPassword, $phone, $teacherId, $teacher) {
            $student = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($temporaryPassword),
                'role' => 'student',
                'phone_number' => $phone,
                'department_id' => $teacher->department_id,
                'is_active' => true,
                'must_change_password' => true,
                'password_set_at' => now(),
            ]);

            TeacherStudent::create([
                'teacher_id' => $teacherId,
                'student_id' => $student->id,
            ]);

            return $student;
        });

        $studentData = $student->only(['id', 'name', 'email', 'phone_number', 'is_active', 'department_id']);
        if ($generatedPassword) {
            $studentData['temporary_password'] = $temporaryPassword;
        }

        return [
            'created' => true,
            'student' => $studentData,
        ];
    }

    /**
     * Remove a student from teacher's list.
     */
    public function destroy(Request $request, $studentId)
    {
        $teacher = $request->user();

        $deleted = TeacherStudent::where('teacher_id', $teacher->id)
            ->where('student_id', $studentId)
            ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Student not found in your list'], 404);
        }

        return response()->json(['message' => 'Student removed from your list']);
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1',
        ]);

        $teacher = $request->user();
        $query = $request->get('q');

        $students = TeacherStudent::where('teacher_id', $teacher->id)
            ->whereHas('student', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->with(['student:id,name,email,phone_number,avatar,is_active'])
            ->paginate(10);

        return response()->json($students);
    }
}
