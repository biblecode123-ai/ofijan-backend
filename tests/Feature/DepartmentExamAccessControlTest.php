<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Exam;
use App\Models\Plan;
use App\Models\Question;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DepartmentExamAccessControlTest extends TestCase
{
    protected Department $accountingDept;
    protected Department $managementDept;
    protected Exam $accountingFreeExam;
    protected Exam $accountingPremiumExam;
    protected Exam $managementFreeExam;
    protected Exam $managementPremiumExam;
    protected Plan $premiumPlan;

    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('roles')) {
            $this->createTables();
        }

        $this->accountingDept = Department::create(['name' => 'Accounting']);
        $this->managementDept = Department::create(['name' => 'Management']);

        $this->premiumPlan = Plan::create([
            'name' => 'Premium Monthly',
            'price' => 200.00,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        $this->accountingFreeExam = Exam::create([
            'exam_title' => 'Accounting 101 Basics',
            'title' => 'Accounting 101 Basics',
            'department_id' => $this->accountingDept->id,
            'is_premium' => false,
            'audience' => 'public',
            'total_time' => 60,
            'is_active' => true,
        ]);

        $this->accountingPremiumExam = Exam::create([
            'exam_title' => 'Accounting Advanced Exit Exam',
            'title' => 'Accounting Advanced Exit Exam',
            'department_id' => $this->accountingDept->id,
            'is_premium' => true,
            'audience' => 'premium',
            'total_time' => 120,
            'is_active' => true,
        ]);

        $this->managementFreeExam = Exam::create([
            'exam_title' => 'Management Principles',
            'title' => 'Management Principles',
            'department_id' => $this->managementDept->id,
            'is_premium' => false,
            'audience' => 'public',
            'total_time' => 60,
            'is_active' => true,
        ]);

        $this->managementPremiumExam = Exam::create([
            'exam_title' => 'Strategic Management Exit Exam',
            'title' => 'Strategic Management Exit Exam',
            'department_id' => $this->managementDept->id,
            'is_premium' => true,
            'audience' => 'premium',
            'total_time' => 120,
            'is_active' => true,
        ]);

        // Attach sample questions
        for ($i = 1; $i <= 3; $i++) {
            $q = Question::create([
                'question_text' => "Question $i",
                'department_id' => $this->accountingDept->id,
            ]);
            DB::table('exam_questions')->insert([
                'exam_id' => $this->accountingFreeExam->id,
                'question_id' => $q->id,
                'order_number' => $i,
                'points' => 1,
            ]);
            DB::table('exam_questions')->insert([
                'exam_id' => $this->accountingPremiumExam->id,
                'question_id' => $q->id,
                'order_number' => $i,
                'points' => 1,
            ]);
        }

        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    private function createTables(): void
    {
        Schema::create('roles', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('departments', function ($table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exam_categories', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->timestamps();
        });

        Schema::create('courses', function ($table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('topics', function ($table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('course_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('passages', function ($table) {
            $table->id();
            $table->text('content')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('instructions', function ($table) {
            $table->id();
            $table->string('context_type')->nullable();
            $table->unsignedBigInteger('context_id')->nullable();
            $table->text('instruction_text')->nullable();
            $table->timestamps();
        });

        Schema::create('question_groups', function ($table) {
            $table->id();
            $table->unsignedBigInteger('exam_id')->nullable();
            $table->timestamps();
        });

        Schema::create('exam_sections', function ($table) {
            $table->id();
            $table->unsignedBigInteger('exam_id')->nullable();
            $table->integer('order')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('plans', function ($table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->integer('duration_days')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->timestamp('premium_expires_at')->nullable();
            $table->timestamp('premium_started_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exams', function ($table) {
            $table->id();
            $table->string('exam_title');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('password')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_daily_quiz')->default(false);
            $table->unsignedBigInteger('department_id')->nullable();
            $table->boolean('is_premium')->default(false);
            $table->string('audience')->default('public');
            $table->integer('total_time')->default(60);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('questions', function ($table) {
            $table->id();
            $table->text('question_text');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('question_options', function ($table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->text('option_text');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();
        });

        Schema::create('exam_questions', function ($table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('question_id');
            $table->integer('order_number')->default(1);
            $table->integer('points')->default(1);
            $table->timestamps();
        });

        Schema::create('subscriptions', function ($table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->string('status')->default('active');
            $table->string('source')->default('payment');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('subscription_payment_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('subscription_payments', function ($table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->string('plan_name')->nullable();
            $table->decimal('plan_price', 10, 2)->nullable();
            $table->unsignedBigInteger('payment_account_id')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('screenshot')->nullable();
            $table->string('previous_screenshot')->nullable();
            $table->text('notes')->nullable();
            $table->text('admin_note')->nullable();
            $table->string('status')->default('pending');
            $table->string('rejection_reason')->nullable();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('receipt_uploaded_at')->nullable();
            $table->date('payment_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Role::create(['name' => 'Student', 'slug' => 'student']);
    }

    private function createStudent(array $attributes = []): User
    {
        $role = Role::where('slug', 'student')->first();
        return User::create(array_merge([
            'name' => 'Test Student',
            'email' => 'student_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'role_id' => $role?->id,
            'department_id' => $this->accountingDept->id,
            'is_active' => true,
            'is_premium' => false,
        ], $attributes));
    }

    /**
     * Test 1: Student cannot access other department free exam
     */
    public function test_student_cannot_access_other_department_free_exam(): void
    {
        $student = $this->createStudent(['department_id' => $this->accountingDept->id]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$this->managementFreeExam->id}/questions");

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'code' => 'DEPARTMENT_ACCESS_DENIED',
            'message' => "This is not your department's exam.",
        ]);
    }

    /**
     * Test 2: Student with Premium subscription CANNOT access other department exam (Premium does not bypass department)
     */
    public function test_premium_student_cannot_bypass_department_restriction(): void
    {
        $student = $this->createStudent([
            'department_id' => $this->accountingDept->id,
            'is_premium' => true,
            'premium_expires_at' => now()->addDays(30),
        ]);

        Subscription::create([
            'user_id' => $student->id,
            'plan_id' => $this->premiumPlan->id,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
        ]);

        // Attempt management premium exam
        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$this->managementPremiumExam->id}/questions");

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'code' => 'DEPARTMENT_ACCESS_DENIED',
            'message' => "This is not your department's exam.",
        ]);
    }

    /**
     * Test 3: Student can access own department free exam without subscription
     */
    public function test_student_can_access_own_department_free_exam(): void
    {
        $student = $this->createStudent(['department_id' => $this->accountingDept->id]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$this->accountingFreeExam->id}/questions");

        $response->assertStatus(200);
    }

    /**
     * Test 4: Student without subscription denied own department premium exam
     */
    public function test_student_without_subscription_denied_own_department_premium_exam(): void
    {
        $student = $this->createStudent([
            'department_id' => $this->accountingDept->id,
            'is_premium' => false,
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$this->accountingPremiumExam->id}/questions");

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'code' => 'PREMIUM_SUBSCRIPTION_REQUIRED',
            'message' => 'An active Premium subscription is required to access this exam.',
        ]);
    }

    /**
     * Test 5: Student with pending payment receives PREMIUM_PAYMENT_PENDING
     */
    public function test_student_with_pending_payment_receives_pending_code(): void
    {
        $student = $this->createStudent(['department_id' => $this->accountingDept->id]);

        SubscriptionPayment::create([
            'user_id' => $student->id,
            'plan_id' => $this->premiumPlan->id,
            'status' => 'pending',
            'amount' => 200.00,
            'transaction_id' => 'TX_12345',
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$this->accountingPremiumExam->id}/questions");

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'code' => 'PREMIUM_PAYMENT_PENDING',
            'message' => 'Your subscription payment is awaiting verification.',
        ]);
    }

    /**
     * Test 6: Student with expired subscription receives PREMIUM_SUBSCRIPTION_EXPIRED
     */
    public function test_student_with_expired_subscription_receives_expired_code(): void
    {
        $student = $this->createStudent([
            'department_id' => $this->accountingDept->id,
            'is_premium' => false,
            'premium_expires_at' => now()->subDays(5),
        ]);

        Subscription::create([
            'user_id' => $student->id,
            'plan_id' => $this->premiumPlan->id,
            'start_date' => now()->subDays(35),
            'end_date' => now()->subDays(5),
            'status' => 'expired',
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$this->accountingPremiumExam->id}/questions");

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'code' => 'PREMIUM_SUBSCRIPTION_EXPIRED',
            'message' => 'Your Premium subscription has expired. Please renew to continue.',
        ]);
    }

    /**
     * Test 7: Student with active subscription can access own department premium exam
     */
    public function test_student_with_active_subscription_can_access_own_department_premium_exam(): void
    {
        $student = $this->createStudent([
            'department_id' => $this->accountingDept->id,
            'is_premium' => true,
            'premium_expires_at' => now()->addDays(30),
        ]);

        Subscription::create([
            'user_id' => $student->id,
            'plan_id' => $this->premiumPlan->id,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$this->accountingPremiumExam->id}/questions");

        $response->assertStatus(200);
    }

    /**
     * Test 8: Unauthenticated guest denied access to department exam (401)
     */
    public function test_guest_denied_access_to_department_exam(): void
    {
        $response = $this->getJson("/api/v1/exams/{$this->accountingFreeExam->id}/questions");

        $response->assertStatus(401);
    }

    /**
     * Test 9: My subscription dashboard endpoint returns complete subscription status
     */
    public function test_my_subscription_dashboard_endpoint(): void
    {
        $student = $this->createStudent([
            'department_id' => $this->accountingDept->id,
            'is_premium' => true,
            'premium_expires_at' => now()->addDays(20),
        ]);

        Subscription::create([
            'user_id' => $student->id,
            'plan_id' => $this->premiumPlan->id,
            'start_date' => now()->subDays(10),
            'end_date' => now()->addDays(20),
            'status' => 'active',
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/subscriptions/my-subscription');

        $response->assertStatus(200);
        $data = $response->json('data') ?? $response->json();
        $this->assertEquals('active', $data['status']);
        $this->assertEquals(20, $data['remaining_days']);
        $this->assertEquals('Accounting', $data['department']['name']);
    }
}
