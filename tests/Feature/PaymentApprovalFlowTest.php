<?php

namespace Tests\Feature;

use App\Models\ApprovedPayment;
use App\Models\PaymentAuditLog;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * End-to-end integration test for the payment approval workflow.
 *
 * Verifies the complete lifecycle:
 *   1. Student submits payment proof          → POST /api/v1/payments/submit-proof
 *   2. Admin approves the payment              → POST /api/v1/admin/payments/{id}/approve
 *   3. ApprovedPayment record is created       → approved_payments table
 *   4. Subscription is created                 → subscriptions table
 *   5. User's premium flag is activated        → users.is_premium = true
 *   6. Audit log is written                    → payment_audit_logs table
 *   7. Dashboard BI revenue endpoint reflects  → GET /api/v1/admin/bi/dashboard/revenue
 */
class PaymentApprovalFlowTest extends TestCase
{
    protected User $adminUser;
    protected User $studentUser;
    protected Plan $premiumPlan;

    protected function setUp(): void
    {
        parent::setUp();

        // SQLite :memory: is recreated per test run — create tables if not present
        if (!Schema::hasTable('roles')) {
            $this->createTables();
            $this->seedData();
        }

        // Fetch or create admin user
        $this->adminUser = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first()
            ?? $this->createUser('admin');

        // Fetch or create student user
        $this->studentUser = User::where('email', 'test_student@ofijan.com')->first()
            ?? $this->createUser('student', [
                'email'         => 'test_student@ofijan.com',
                'is_premium'    => false,
            ]);

        // Fetch the premium plan
        $this->premiumPlan = Plan::where('price', '>', 0)->first()
            ?? Plan::create([
                'name'          => 'Premium Monthly',
                'price'         => 200.00,
                'duration_days' => 30,
                'is_active'     => true,
            ]);

        // Wrap each test in a transaction for isolation
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    // ─── Table Creation ──────────────────────────────────────────

    private function createTables(): void
    {
        Schema::create('roles', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->timestamp('premium_expires_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
        });

        Schema::create('personal_access_tokens', function ($table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('plans', function ($table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('duration_days')->default(30);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('subscription_payments', function ($table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->string('plan_name')->nullable();
            $table->decimal('plan_price', 10, 2)->default(0);
            $table->unsignedBigInteger('payment_account_id')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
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

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('set null');
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('subscriptions', function ($table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->string('status')->default('active');
            $table->string('source')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('subscription_payment_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('approved_payments', function ($table) {
            $table->id();
            $table->unsignedBigInteger('payment_request_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('subscription_id')->nullable();
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('payment_method', 100)->nullable();
            $table->string('transaction_id', 255)->nullable();
            $table->unsignedBigInteger('approved_by');
            $table->timestamp('approved_at')->useCurrent();
            $table->string('plan_name', 255)->nullable();
            $table->decimal('plan_price', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('payment_request_id')->references('id')->on('subscription_payments')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('subscription_id')->references('id')->on('subscriptions')->onDelete('set null');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('cascade');

            $table->index('approved_at');
            $table->index(['approved_at', 'plan_id']);
        });

        Schema::create('payment_audit_logs', function ($table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_type');
            $table->string('event');
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();
            $table->text('notes')->nullable();
            $table->text('metadata')->nullable();
            $table->timestamp('created_at');

            $table->foreign('payment_id')->references('id')->on('subscription_payments')->onDelete('cascade');
            $table->foreign('actor_id')->references('id')->on('users')->onDelete('set null');

            $table->index('payment_id');
        });
    }

    // ─── Seeding ─────────────────────────────────────────────────

    private function seedData(): void
    {
        $roles = [
            ['id' => 1, 'name' => 'Administrator', 'slug' => 'admin',    'description' => 'Administrator'],
            ['id' => 2, 'name' => 'Student',       'slug' => 'student',  'description' => 'Student'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }

    private function createUser(string $roleSlug, array $overrides = []): User
    {
        $role = Role::where('slug', $roleSlug)->first();
        $name = $roleSlug === 'admin' ? 'Admin User' : 'Test Student';

        return User::factory()->create(array_merge([
            'name'       => $name,
            'email'      => $roleSlug === 'admin'
                ? 'admin_' . uniqid() . '@ofijan.com'
                : 'student_' . uniqid() . '@ofijan.com',
            'role_id'    => $role->id,
            'is_active'  => true,
            'is_premium' => false,
        ], $overrides));
    }

    // ─── Tests ───────────────────────────────────────────────────

    /** @test */
    public function student_can_submit_payment_proof()
    {
        $response = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-TEST-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('subscription_payments', [
            'user_id'  => $this->studentUser->id,
            'plan_id'  => $this->premiumPlan->id,
            'amount'   => $this->premiumPlan->price,
            'status'   => 'pending',
        ]);
    }

    /** @test */
    public function admin_can_approve_payment_and_approved_payment_record_is_created()
    {
        // ── Step 1: Student submits payment proof ──────────────
        $submitResponse = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-INTEGRATION-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
        ]);

        $submitResponse->assertStatus(201);
        $paymentId = $submitResponse->json('data.id') ?? $submitResponse->json('payment.id');
        $this->assertNotNull($paymentId, 'Payment ID must be returned after submission.');

        // ── Step 2: Admin approves the payment ─────────────────
        $approveResponse = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/approve");

        $approveResponse->assertStatus(200);

        // ── Step 3: Verify SubscriptionPayment was approved ────
        $this->assertDatabaseHas('subscription_payments', [
            'id'     => $paymentId,
            'status' => 'approved',
        ]);

        $payment = SubscriptionPayment::find($paymentId);
        $this->assertNotNull($payment->approved_at, 'approved_at must be set on payment.');
        $this->assertEquals($this->adminUser->id, $payment->admin_id, 'admin_id must match.');

        // ── Step 4: Verify Subscription was created ────────────
        $this->assertDatabaseHas('subscriptions', [
            'user_id'                 => $this->studentUser->id,
            'plan_id'                 => $this->premiumPlan->id,
            'subscription_payment_id' => $paymentId,
            'status'                  => 'active',
        ]);

        $subscription = Subscription::where('subscription_payment_id', $paymentId)->first();
        $this->assertNotNull($subscription, 'Subscription must exist.');
        $this->assertTrue(
            $subscription->end_date->isFuture(),
            'Subscription end_date must be in the future.'
        );
        $this->assertEquals(
            $subscription->start_date->addDays($this->premiumPlan->duration_days)->format('Y-m-d'),
            $subscription->end_date->format('Y-m-d'),
            'Subscription duration must match plan duration_days.'
        );
        $this->assertEquals($this->adminUser->id, $subscription->created_by, 'created_by must be the admin.');

        // ── Step 5: Verify ApprovedPayment record was created ──
        $this->assertDatabaseHas('approved_payments', [
            'payment_request_id' => $paymentId,
            'user_id'            => $this->studentUser->id,
            'subscription_id'    => $subscription->id,
            'plan_id'            => $this->premiumPlan->id,
            'amount'             => $this->premiumPlan->price,
            'approved_by'        => $this->adminUser->id,
            'plan_name'          => $this->premiumPlan->name,
            'plan_price'         => $this->premiumPlan->price,
        ]);

        $approvedPayment = ApprovedPayment::where('payment_request_id', $paymentId)->first();
        $this->assertNotNull($approvedPayment, 'ApprovedPayment must be created.');
        $this->assertEquals('Telebirr', $approvedPayment->payment_method);
        $this->assertNotNull($approvedPayment->approved_at, 'approved_at must be set.');

        // ── Step 6: Verify user's premium flag was activated ───
        $this->studentUser->refresh();
        $this->assertTrue($this->studentUser->is_premium, 'User must be premium after approval.');
        $this->assertNotNull($this->studentUser->premium_expires_at, 'premium_expires_at must be set.');

        // ── Step 7: Verify audit log was written ───────────────
        $this->assertDatabaseHas('payment_audit_logs', [
            'payment_id' => $paymentId,
            'actor_id'   => $this->adminUser->id,
            'actor_type' => 'admin',
            'event'      => 'approved',
            'old_status' => 'pending',
            'new_status' => 'approved',
        ]);

        // ── Step 8: Verify dashboard revenue endpoint reflects the change ──
        $revenueResponse = $this->actingAs($this->adminUser, 'sanctum')
            ->getJson('/api/v1/admin/bi/dashboard/revenue');

        $revenueResponse->assertStatus(200);

        $revenueData = $revenueResponse->json('data') ?? $revenueResponse->json();
        $this->assertNotNull($revenueData, 'Revenue response must contain data.');

        // Check the new ApprovedPayment is counted
        $this->assertGreaterThanOrEqual(
            (float) $this->premiumPlan->price,
            (float) ($revenueData['lifetime_revenue'] ?? 0),
            'lifetime_revenue must include the newly approved payment amount.'
        );

        // Check paying_subscribers increased
        $this->assertGreaterThanOrEqual(
            1,
            (int) ($revenueData['paying_subscribers'] ?? 0),
            'paying_subscribers must be at least 1 after approval.'
        );

        // Check daily/weekly/monthly revenue arrays are populated
        $this->assertIsArray($revenueData['daily_revenue'] ?? null, 'daily_revenue must be an array.');
        $this->assertIsArray($revenueData['weekly_revenue'] ?? null, 'weekly_revenue must be an array.');
        $this->assertIsArray($revenueData['monthly_revenue'] ?? null, 'monthly_revenue must be an array.');
    }

    /** @test */
    public function duplicate_approval_is_prevented()
    {
        // ── Create and approve a payment ────────────────────────
        $submitResponse = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-DUP-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
        ]);

        $paymentId = $submitResponse->json('data.id') ?? $submitResponse->json('payment.id');

        $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/approve")
            ->assertStatus(200);

        // ── Attempt second approval ─────────────────────────────
        $secondResponse = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/approve");

        $secondResponse->assertStatus(422); // Or 400 — should fail

        // ── Verify only one ApprovedPayment exists ──────────────
        $count = ApprovedPayment::where('payment_request_id', $paymentId)->count();
        $this->assertEquals(1, $count, 'Only one ApprovedPayment should exist per payment request.');
    }

    /** @test */
    public function approved_payments_table_populates_correctly_with_backfill_seeder()
    {
        // ── Simulate existing approved payment (as if approved before migration) ──
        $payment = SubscriptionPayment::create([
            'user_id'      => $this->studentUser->id,
            'plan_id'      => $this->premiumPlan->id,
            'plan_name'    => $this->premiumPlan->name,
            'plan_price'   => $this->premiumPlan->price,
            'amount'       => $this->premiumPlan->price,
            'status'       => 'approved',
            'admin_id'     => $this->adminUser->id,
            'approved_at'  => now(),
            'payment_method' => 'CBE Birr',
            'transaction_id' => 'TX-BACKFILL-' . uniqid(),
        ]);

        // ── Run the backfill logic manually (simulating BackfillApprovedPaymentsSeeder) ──
        $exists = ApprovedPayment::where('payment_request_id', $payment->id)->exists();
        $this->assertFalse($exists, 'ApprovedPayment should not exist before backfill.');

        $plan = $payment->plan;

        ApprovedPayment::create([
            'payment_request_id' => $payment->id,
            'user_id'            => $payment->user_id,
            'subscription_id'    => null, // No linked subscription for legacy payments
            'plan_id'            => $payment->plan_id,
            'amount'             => $payment->amount ?? ($plan?->price ?? 0),
            'payment_method'     => $payment->payment_method,
            'transaction_id'     => $payment->transaction_id,
            'approved_by'        => $payment->admin_id ?? 1,
            'approved_at'        => $payment->approved_at ?? $payment->updated_at,
            'plan_name'          => $plan?->name ?? $payment->plan_name ?? 'Unknown',
            'plan_price'         => $plan?->price ?? $payment->plan_price ?? 0,
        ]);

        // ── Verify backfill worked ──────────────────────────────
        $this->assertDatabaseHas('approved_payments', [
            'payment_request_id' => $payment->id,
            'amount'             => $this->premiumPlan->price,
            'payment_method'     => 'CBE Birr',
        ]);

        // ── Verify dashboard revenue includes backfilled data ───
        $revenueResponse = $this->actingAs($this->adminUser, 'sanctum')
            ->getJson('/api/v1/admin/bi/dashboard/revenue');

        $revenueResponse->assertStatus(200);
        $revenueData = $revenueResponse->json('data') ?? $revenueResponse->json();

        $this->assertGreaterThanOrEqual(
            (float) $this->premiumPlan->price,
            (float) ($revenueData['lifetime_revenue'] ?? 0),
            'lifetime_revenue must include backfilled data.'
        );
    }
}
