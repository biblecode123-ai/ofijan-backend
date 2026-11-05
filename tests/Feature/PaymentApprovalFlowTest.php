<?php

namespace Tests\Feature;

use App\Models\ApprovedPayment;
use App\Models\PaymentAuditLog;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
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

        // Receipts go to the public disk; keep them in-memory in tests.
        Storage::fake('public');

        // The BI revenue endpoint caches analytics; array-cache persists
        // across test methods in the same process, so clear it per test.
        Cache::flush();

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
            $table->unsignedBigInteger('department_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->timestamp('premium_expires_at')->nullable();
            $table->timestamp('premium_started_at')->nullable();
            $table->string('telegram_username')->nullable();
            $table->string('telegram_chat_id')->nullable();
            $table->boolean('email_verified')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
        });

        // Admin payment details view resolves user->department; provide a
        // minimal departments table so the endpoint works in tests.
        Schema::create('departments', function ($table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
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
            $table->unsignedInteger('plan_duration_days')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->string('gateway_reference')->nullable();
            $table->text('gateway_checkout_url')->nullable();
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

        // Mirror the production partial-unique-index migration
        // (2026_08_10_000003_add_open_request_unique_index_to_subscription_payments):
        // a student can never hold two OPEN requests (pending / re_upload_requested)
        // for the same plan, while approved/rejected rows stay unconstrained so
        // renewals keep working. SQLite supports native partial indexes; MySQL
        // emulates the same invariant with a generated column in the migration.
        DB::statement(
            'CREATE UNIQUE INDEX subscription_payments_open_request_unique '
            . 'ON subscription_payments (user_id, plan_id) '
            . "WHERE status IN ('pending', 're_upload_requested')"
        );

        Schema::create('payment_accounts', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('account_number')->nullable();
            $table->string('account_holder_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_type')->nullable();
            $table->string('qr_code')->nullable();
            $table->text('instructions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('subscriptions', function ($table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('department_id')->nullable();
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
            $table->unsignedBigInteger('payment_request_id')->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('subscription_id')->nullable();
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('payment_method', 100)->nullable();
            $table->string('transaction_id', 255)->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->useCurrent();
            $table->string('plan_name', 255)->nullable();
            $table->decimal('plan_price', 10, 2)->default(0);
            $table->string('status', 30)->default('approved');
            $table->timestamp('reversed_at')->nullable();
            $table->string('reversal_reason', 255)->nullable();
            $table->timestamps();

            $table->foreign('payment_request_id')->references('id')->on('subscription_payments')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('subscription_id')->references('id')->on('subscriptions')->onDelete('set null');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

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

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * A real 1x1 PNG wrapped as an uploaded file.
     * UploadedFile::fake()->image() requires GD; this works without it
     * and still passes the `image|mimes:png` validation rules.
     */
    private function makeScreenshot(): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $path = tempnam(sys_get_temp_dir(), 'receipt') . '.png';
        file_put_contents($path, $png);

        return new UploadedFile($path, 'receipt.png', 'image/png', null, true);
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
        $departmentId = DB::table('departments')->value('id');
        if (! $departmentId) {
            $departmentData = ['name' => 'Payment Test Department'];

            if (Schema::hasColumn('departments', 'college_id')) {
                $collegeId = DB::table('colleges')->value('id');
                if (! $collegeId) {
                    $collegeId = DB::table('colleges')->insertGetId([
                        'name' => 'Payment Test College',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                $departmentData['college_id'] = $collegeId;
            }

            if (Schema::hasColumn('departments', 'exam_category_id')) {
                $categoryId = DB::table('exam_categories')->value('id');
                if (! $categoryId) {
                    $categoryId = DB::table('exam_categories')->insertGetId([
                        'name' => 'Payment Test Category',
                        'slug' => 'payment-test-' . uniqid(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                $departmentData['exam_category_id'] = $categoryId;
            }

            $departmentData['created_at'] = now();
            $departmentData['updated_at'] = now();
            $departmentId = DB::table('departments')->insertGetId($departmentData);
        }

        return User::factory()->create(array_merge([
            'name'       => $name,
            'email'      => $roleSlug === 'admin'
                ? 'admin_' . uniqid() . '@ofijan.com'
                : 'student_' . uniqid() . '@ofijan.com',
            'role_id'    => $role->id,
            'department_id' => $roleSlug === 'student' ? $departmentId : null,
            'is_active'  => true,
            'is_premium' => false,
        ], $overrides));
    }

    // ─── Tests ───────────────────────────────────────────────────

    /** @test */
    public function student_can_submit_payment_proof()
    {
        $response = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-TEST-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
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
    public function admin_cannot_manually_approve_a_chapa_payment()
    {
        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => 'OFJ-ADMIN-GUARD-' . uniqid(),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$payment->id}/approve");

        $response->assertStatus(409);
        $this->assertDatabaseHas('subscription_payments', [
            'id' => $payment->id,
            'status' => 'pending',
            'payment_method' => 'Chapa',
        ]);
        $this->assertDatabaseMissing('subscriptions', [
            'subscription_payment_id' => $payment->id,
        ]);
        $this->assertDatabaseMissing('approved_payments', [
            'payment_request_id' => $payment->id,
        ]);
    }

    /** @test */
    public function chapa_payment_cannot_be_approved_without_explicit_provider_verification()
    {
        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => 'OFJ-SERVICE-GUARD-' . uniqid(),
            'status' => 'pending',
        ]);

        try {
            app(\App\Services\SubscriptionPaymentService::class)->approvePayment($payment->id);
            $this->fail('A Chapa payment must not be approved without server-side verification.');
        } catch (\Exception $e) {
            $this->assertStringContainsString('server-side Chapa verification', $e->getMessage());
        }

        $this->assertDatabaseHas('subscription_payments', [
            'id' => $payment->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseMissing('subscriptions', [
            'subscription_payment_id' => $payment->id,
        ]);
    }

    /** @test */
    public function chapa_webhook_rejects_missing_or_invalid_signature()
    {
        config(['services.chapa.webhook_secret' => 'test-webhook-secret']);

        $payload = json_encode([
            'event' => 'charge.success',
            'tx_ref' => 'OFJ-UNTRUSTED-' . uniqid(),
            'status' => 'success',
        ]);

        $response = $this->call(
            'POST',
            '/api/v1/payments/chapa/webhook',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_CHAPA_SIGNATURE' => str_repeat('0', 64)],
            $payload
        );

        $response->assertStatus(401);

        // Chapa also documents the legacy chapa-signature header. If that
        // header is valid, it is sufficient even when x-chapa-signature fails.
        $legacySignature = hash_hmac('sha256', 'test-webhook-secret', 'test-webhook-secret');
        $legacyResponse = $this->call(
            'POST',
            '/api/v1/payments/chapa/webhook',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_CHAPA_SIGNATURE' => str_repeat('0', 64),
                'HTTP_CHAPA_SIGNATURE' => $legacySignature,
            ],
            $payload
        );
        $legacyResponse->assertStatus(200);
    }

    /** @test */
    public function valid_chapa_webhook_verifies_and_fulfills_once()
    {
        config([
            'services.chapa.webhook_secret' => 'test-webhook-secret',
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
        ]);

        $txRef = 'OFJ-WEBHOOK-' . strtoupper(uniqid());
        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'status' => 'pending',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'api.chapa.co/v1/transaction/verify/' . $txRef => \Illuminate\Support\Facades\Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => $txRef,
                    'status' => 'success',
                    'amount' => (string) $this->premiumPlan->price,
                    'currency' => 'ETB',
                    'mode' => 'test',
                ],
            ], 200),
        ]);

        $payload = json_encode(['event' => 'charge.success', 'tx_ref' => $txRef, 'status' => 'success']);
        $signature = hash_hmac('sha256', $payload, 'test-webhook-secret');

        for ($attempt = 0; $attempt < 2; $attempt++) {
            $response = $this->call(
                'POST',
                '/api/v1/payments/chapa/webhook',
                [],
                [],
                [],
                ['CONTENT_TYPE' => 'application/json', 'HTTP_X_CHAPA_SIGNATURE' => $signature],
                $payload
            );
            $response->assertStatus(200);
        }

        $this->assertDatabaseHas('subscription_payments', ['id' => $payment->id, 'status' => 'approved']);
        $this->assertSame(1, Subscription::where('subscription_payment_id', $payment->id)->count());
        $this->assertSame(1, ApprovedPayment::where('payment_request_id', $payment->id)->count());
    }

    /** @test */
    public function missing_chapa_credentials_do_not_create_a_stranded_payment_request()
    {
        config(['services.chapa.secret_key' => null]);

        $response = $this->actingAs($this->studentUser, 'sanctum')
            ->postJson('/api/v1/payments/chapa/initiate', ['plan_id' => $this->premiumPlan->id]);

        $response->assertStatus(503)->assertJsonPath('success', false);

        $this->assertSame(
            0,
            SubscriptionPayment::where('user_id', $this->studentUser->id)
                ->where('plan_id', $this->premiumPlan->id)
                ->where('payment_method', 'Chapa')
                ->count()
        );
    }

    /** @test */
    public function ambiguous_chapa_initialization_stays_pending_and_blocks_a_second_charge()
    {
        config([
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
        ]);

        IlluminateSupportFacadesHttp::fake([
            'api.chapa.co/v1/transaction/initialize' => function () {
                throw new IlluminateHttpClientConnectionException('Simulated timeout after request dispatch.');
            },
        ]);

        $first = $this->actingAs($this->studentUser, 'sanctum')
            ->postJson('/api/v1/payments/chapa/initiate', ['plan_id' => $this->premiumPlan->id]);

        $first->assertStatus(502)
            ->assertJsonPath('success', false)
            ->assertJsonPath('data.requires_verification', true);

        $txRef = $first->json('data.tx_ref');
        $this->assertNotEmpty($txRef);
        $this->assertDatabaseHas('subscription_payments', [
            'transaction_id' => $txRef,
            'payment_method' => 'Chapa',
            'status' => 'pending',
        ]);

        $second = $this->actingAs($this->studentUser, 'sanctum')
            ->postJson('/api/v1/payments/chapa/initiate', ['plan_id' => $this->premiumPlan->id]);

        $second->assertStatus(409)
            ->assertJsonPath('data.tx_ref', $txRef)
            ->assertJsonPath('data.requires_verification', true);

        $this->assertSame(
            1,
            SubscriptionPayment::where('user_id', $this->studentUser->id)
                ->where('plan_id', $this->premiumPlan->id)
                ->where('payment_method', 'Chapa')
                ->count()
        );
    }

    /** @test */
    public function delayed_chapa_failure_does_not_reopen_an_old_request_when_a_newer_checkout_is_pending()
    {
        config([
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
            'services.chapa.retry_window_minutes' => 60,
        ]);

        $oldTxRef = 'OFJ-OLD-' . strtoupper(uniqid());
        $oldPayment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $oldTxRef,
            'status' => 'rejected',
        ]);

        $newTxRef = 'OFJ-NEW-' . strtoupper(uniqid());
        $newPayment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $newTxRef,
            'status' => 'pending',
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/' . $oldTxRef => Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => $oldTxRef,
                    'status' => 'failed',
                    'amount' => (string) $this->premiumPlan->price,
                    'currency' => 'ETB',
                    'mode' => 'test',
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->studentUser, 'sanctum')
            ->postJson('/api/v1/payments/chapa/verify', ['tx_ref' => $oldTxRef]);

        $response->assertOk()
            ->assertJsonPath('data.status', 'failed');

        $this->assertDatabaseHas('subscription_payments', [
            'id' => $oldPayment->id,
            'status' => 'rejected',
        ]);
        $this->assertDatabaseHas('subscription_payments', [
            'id' => $newPayment->id,
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function student_can_resume_their_existing_chapa_checkout_without_creating_a_second_payment()
    {
        $checkoutUrl = 'https://checkout.chapa.co/pay/existing-test-checkout';
        $txRef = 'OFJ-RESUME-' . strtoupper(uniqid());

        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'gateway_checkout_url' => $checkoutUrl,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->studentUser, 'sanctum')
            ->postJson('/api/v1/payments/chapa/initiate', ['plan_id' => $this->premiumPlan->id]);

        $response->assertOk()
            ->assertJsonPath('data.payment_id', $payment->id)
            ->assertJsonPath('data.tx_ref', $txRef)
            ->assertJsonPath('data.checkout_url', $checkoutUrl)
            ->assertJsonPath('data.resumed', true);

        $this->assertSame(
            1,
            SubscriptionPayment::where('user_id', $this->studentUser->id)
                ->where('plan_id', $this->premiumPlan->id)
                ->where('payment_method', 'Chapa')
                ->count()
        );
    }

    /** @test */
    public function failed_chapa_callback_keeps_request_open_during_retry_window()
    {
        config([
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
            'services.chapa.retry_window_minutes' => 60,
        ]);

        $txRef = 'OFJ-FAILED-' . strtoupper(uniqid());
        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'status' => 'pending',
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/' . $txRef => Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => $txRef,
                    'status' => 'failed',
                    'amount' => (string) $this->premiumPlan->price,
                    'currency' => 'ETB',
                    'mode' => 'test',
                ],
            ], 200),
        ]);

        $response = $this->get('/api/v1/payments/chapa/callback?tx_ref=' . urlencode($txRef));

        $response->assertRedirect();
        $this->assertStringContainsString('status=failed', $response->headers->get('Location'));
        $this->assertDatabaseHas('subscription_payments', ['id' => $payment->id, 'status' => 'pending']);
        $this->assertDatabaseMissing('subscriptions', ['subscription_payment_id' => $payment->id]);
    }

    /** @test */
    public function late_chapa_success_does_not_automatically_fulfill_over_a_newer_payment()
    {
        config([
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
        ]);

        $txRef = 'OFJ-LATE-SUCCESS-' . strtoupper(uniqid());
        $oldChapaPayment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'status' => 'rejected',
        ]);

        $newerManualPayment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'CBE Birr',
            'transaction_id' => 'MANUAL-' . strtoupper(uniqid()),
            'status' => 'pending',
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/' . $txRef => Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => $txRef,
                    'status' => 'success',
                    'amount' => (string) $this->premiumPlan->price,
                    'currency' => 'ETB',
                    'mode' => 'test',
                ],
            ], 200),
        ]);

        $response = $this->get('/api/v1/payments/chapa/callback?tx_ref=' . urlencode($txRef));

        $response->assertRedirect();
        $this->assertStringContainsString('status=pending', $response->headers->get('Location'));
        $this->assertDatabaseHas('subscription_payments', ['id' => $oldChapaPayment->id, 'status' => 'rejected']);
        $this->assertDatabaseHas('subscription_payments', ['id' => $newerManualPayment->id, 'status' => 'pending']);
        $this->assertDatabaseMissing('subscriptions', ['subscription_payment_id' => $oldChapaPayment->id]);
    }

    /** @test */
    public function failed_chapa_callback_closes_request_after_retry_window()
    {
        config([
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
            'services.chapa.retry_window_minutes' => 0,
        ]);

        $txRef = 'OFJ-FAILED-EXPIRED-' . strtoupper(uniqid());
        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'status' => 'pending',
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/' . $txRef => Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => $txRef,
                    'status' => 'failed',
                    'amount' => (string) $this->premiumPlan->price,
                    'currency' => 'ETB',
                    'mode' => 'test',
                ],
            ], 200),
        ]);

        $response = $this->get('/api/v1/payments/chapa/callback?tx_ref=' . urlencode($txRef));

        $response->assertRedirect();
        $this->assertStringContainsString('status=failed', $response->headers->get('Location'));
        $this->assertDatabaseHas('subscription_payments', ['id' => $payment->id, 'status' => 'rejected']);
    }

    /** @test */
    public function signed_chapa_refund_webhook_revokes_only_the_related_subscription()
    {
        config([
            'services.chapa.webhook_secret' => 'test-webhook-secret',
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
        ]);

        $txRef = 'OFJ-REFUND-' . strtoupper(uniqid());
        $this->studentUser->update([
            'is_premium' => true,
            'premium_expires_at' => now()->addDays(30),
        ]);

        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'status' => 'approved',
        ]);

        $subscription = Subscription::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'start_date' => now()->subDays(1),
            'end_date' => now()->addDays(29),
            'status' => 'active',
            'subscription_payment_id' => $payment->id,
        ]);

        ApprovedPayment::create([
            'payment_request_id' => $payment->id,
            'user_id' => $this->studentUser->id,
            'subscription_id' => $subscription->id,
            'plan_id' => $this->premiumPlan->id,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'approved_by' => null,
            'approved_at' => now(),
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/' . $txRef => Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => $txRef,
                    'status' => 'refunded',
                    'amount' => (string) $this->premiumPlan->price,
                    'currency' => 'ETB',
                    'mode' => 'test',
                ],
            ], 200),
        ]);

        $payload = json_encode([
            'event' => 'charge.refunded',
            'status' => 'refunded',
            'tx_ref' => $txRef,
            'amount' => (string) $this->premiumPlan->price,
            'currency' => 'ETB',
            'mode' => 'test',
        ]);
        $signature = hash_hmac('sha256', $payload, 'test-webhook-secret');

        $response = $this->call(
            'POST',
            '/api/v1/payments/chapa/webhook',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_CHAPA_SIGNATURE' => $signature],
            $payload
        );

        $response->assertStatus(200);
        $this->assertDatabaseHas('subscription_payments', ['id' => $payment->id, 'status' => 'refunded']);
        $this->assertDatabaseHas('subscriptions', ['id' => $subscription->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('approved_payments', ['payment_request_id' => $payment->id, 'status' => 'refunded']);
        $this->assertSame(0, ApprovedPayment::approved()->count());
    }

    /** @test */
    public function student_verification_reconciles_a_provider_confirmed_refund()
    {
        config([
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.environment' => 'test',
        ]);

        $txRef = 'OFJ-STUDENT-REFUND-' . strtoupper(uniqid());
        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => $this->premiumPlan->duration_days,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'status' => 'approved',
        ]);

        $subscription = Subscription::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(29),
            'status' => 'active',
            'subscription_payment_id' => $payment->id,
        ]);

        ApprovedPayment::create([
            'payment_request_id' => $payment->id,
            'user_id' => $this->studentUser->id,
            'subscription_id' => $subscription->id,
            'plan_id' => $this->premiumPlan->id,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Chapa',
            'transaction_id' => $txRef,
            'approved_by' => null,
            'approved_at' => now(),
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/' . $txRef => Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => $txRef,
                    'status' => 'refunded',
                    'amount' => (string) $this->premiumPlan->price,
                    'currency' => 'ETB',
                    'mode' => 'test',
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->studentUser, 'sanctum')
            ->postJson('/api/v1/payments/chapa/verify', ['tx_ref' => $txRef]);

        $response->assertOk()->assertJsonPath('data.status', 'refunded');
        $this->assertDatabaseHas('subscription_payments', ['id' => $payment->id, 'status' => 'refunded']);
        $this->assertDatabaseHas('subscriptions', ['id' => $subscription->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('approved_payments', ['payment_request_id' => $payment->id, 'status' => 'refunded']);
    }

    /** @test */
    public function renewal_extends_the_existing_department_subscription_using_the_purchased_duration_snapshot()
    {
        $existingEnd = now()->addDays(12)->startOfSecond();

        Subscription::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'start_date' => now()->subDays(18),
            'end_date' => $existingEnd,
            'status' => 'active',
            'subscription_payment_id' => null,
        ]);

        $payment = SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'department_id' => $this->studentUser->department_id,
            'plan_id' => $this->premiumPlan->id,
            'plan_name' => $this->premiumPlan->name,
            'plan_price' => $this->premiumPlan->price,
            'plan_duration_days' => 30,
            'amount' => $this->premiumPlan->price,
            'payment_method' => 'Telebirr',
            'transaction_id' => 'TX-RENEW-' . uniqid(),
            'status' => 'pending',
        ]);

        // Changing the current plan must not change this already-purchased term.
        $this->premiumPlan->update(['duration_days' => 60]);

        $response = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$payment->id}/approve");

        $response->assertOk();

        $renewal = Subscription::where('subscription_payment_id', $payment->id)->firstOrFail();
        $this->assertEquals($existingEnd->toDateTimeString(), $renewal->start_date->toDateTimeString());
        $this->assertEquals($existingEnd->copy()->addDays(30)->toDateTimeString(), $renewal->end_date->toDateTimeString());
        $this->assertDatabaseHas('approved_payments', ['payment_request_id' => $payment->id, 'status' => 'approved']);
    }

    /** @test */
    public function admin_can_approve_payment_and_approved_payment_record_is_created()
    {
        // ── Step 1: Student submits payment proof ──────────────
        $submitResponse = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-INTEGRATION-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);

        $submitResponse->assertStatus(201);
        $paymentId = $submitResponse->json('data.payment.id');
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
        $submitResponse = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-DUP-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);

        $paymentId = $submitResponse->json('data.payment.id');

        $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/approve")
            ->assertStatus(200);

        // ── Attempt second approval ─────────────────────────────
        $secondResponse = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/approve");

        $secondResponse->assertStatus(400); // V1 approve returns 400 for non-actionable payments

        // ── Verify only one ApprovedPayment exists ──────────────
        $count = ApprovedPayment::where('payment_request_id', $paymentId)->count();
        $this->assertEquals(1, $count, 'Only one ApprovedPayment should exist per payment request.');
    }

    /** @test */
    public function renewal_with_previously_approved_transaction_reference_is_allowed()
    {
        $txId = 'TX-RENEWAL-' . uniqid();

        // ── First purchase: submit proof with a reference, admin approves ──
        $submit = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $txId,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submit->assertStatus(201);

        $paymentId = $submit->json('data.payment.id');
        $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/approve")
            ->assertStatus(200);

        // ── Renewal: same reference must NOT be blocked by a stale 422 ──
        $renewal = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $txId,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);

        $renewal->assertStatus(201);

        $this->assertDatabaseHas('subscription_payments', [
            'user_id'        => $this->studentUser->id,
            'plan_id'        => $this->premiumPlan->id,
            'transaction_id' => $txId,
            'status'         => 'pending',
        ]);

        // Two rows share the reference: one approved (first) + one pending (renewal).
        $this->assertEquals(2, SubscriptionPayment::where('user_id', $this->studentUser->id)
            ->where('transaction_id', $txId)->count());
    }

    /** @test */
    public function duplicate_open_transaction_reference_is_still_rejected()
    {
        $txId = 'TX-DUP-OPEN-' . uniqid();

        $first = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $txId,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $first->assertStatus(201);

        // Second submission with the SAME reference while the first is still
        // pending must be rejected (scoped unique rule: open statuses, same user).
        $second = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $txId,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);

        $second->assertStatus(422);

        // The scoped-rule failure should surface the custom, self-explanatory
        // message rather than the generic "already been taken".
        $this->assertStringContainsString(
            'already in use on an open payment request',
            json_encode($second->json('errors') ?? []),
            'The duplicate-open reference rejection should use the custom TX_ID_UNIQUE_MESSAGE.'
        );
    }

    /** @test */
    public function student_can_reupload_own_payment_with_same_transaction_reference()
    {
        $txId = 'TX-REUPLOAD-' . uniqid();

        // ── Student submits proof (becomes pending) ──────────────
        $submit = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $txId,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submit->assertStatus(201);

        $paymentId = $submit->json('data.payment.id');

        // ── Admin requests a re-upload (status → re_upload_requested) ──
        $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/request-re-upload", [
                'admin_note' => 'Receipt is blurry, please upload a clearer one.',
            ])
            ->assertStatus(200);

        $this->assertDatabaseHas('subscription_payments', [
            'id'     => $paymentId,
            'status' => 're_upload_requested',
        ]);

        // ── Student re-uploads with the SAME reference (their own row):
        //    the ignoreId exclusion must let this through instead of a 422. ──
        $reupload = $this->actingAs($this->studentUser, 'sanctum')
            ->post("/api/v1/payments/{$paymentId}/re-upload", [
                'transaction_id'  => $txId,
                'payment_method'  => 'Telebirr',
                'payment_date'    => now()->format('Y-m-d'),
                'screenshot'      => $this->makeScreenshot(),
            ]);

        $reupload->assertStatus(200);

        $this->assertDatabaseHas('subscription_payments', [
            'id'             => $paymentId,
            'transaction_id' => $txId,
            'status'         => 'pending',
        ]);
    }

    /** @test */
    public function student_full_lifecycle_initiate_submit_reject_reupload_approve()
    {
        // ── Step 1: initiate creates a pending payment ───────────
        $initiate = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/initiate', [
            'plan_id' => $this->premiumPlan->id,
        ]);
        $initiate->assertStatus(201);
        $paymentAId = $initiate->json('data.payment.id');
        $this->assertNotNull($paymentAId);

        $this->assertDatabaseHas('subscription_payments', [
            'id'      => $paymentAId,
            'user_id' => $this->studentUser->id,
            'status'  => 'pending',
        ]);

        // ── Step 2: submit-proof must REUSE the initiated payment ──
        $txA = 'TX-LIFECYCLE-A-' . uniqid();
        $submit = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $txA,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submit->assertStatus(201);
        $this->assertEquals(
            $paymentAId,
            $submit->json('data.payment.id'),
            'submit-proof must reuse the initiated payment id (no duplicate row).'
        );
        $this->assertEquals(
            1,
            SubscriptionPayment::where('user_id', $this->studentUser->id)->count(),
            'The reuse path must not create a second payment row.'
        );
        $this->assertDatabaseHas('subscription_payments', [
            'id'             => $paymentAId,
            'transaction_id' => $txA,
            'status'         => 'pending',
        ]);

        // ── Step 3: admin rejects the first attempt ──────────────
        $reject = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentAId}/reject", [
                'admin_note'       => 'Receipt does not match the account on file.',
                'rejection_reason' => 'payment_not_found',
            ]);
        $reject->assertStatus(200);
        $this->assertDatabaseHas('subscription_payments', ['id' => $paymentAId, 'status' => 'rejected']);

        // ── Step 4: student starts over after rejection ──────────
        $initiate2 = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/initiate', [
            'plan_id' => $this->premiumPlan->id,
        ]);
        $initiate2->assertStatus(201);
        $paymentBId = $initiate2->json('data.payment.id');
        $this->assertNotEquals($paymentAId, $paymentBId, 'A fresh payment request must be created after rejection.');

        $txB = 'TX-LIFECYCLE-B-' . uniqid();
        $submit2 = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $txB,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submit2->assertStatus(201);
        $this->assertEquals($paymentBId, $submit2->json('data.payment.id'), 'Second submit-proof must reuse the second initiated payment.');

        // ── Step 5: admin requests re-upload; student re-uploads ──
        $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentBId}/request-re-upload", [
                'admin_note' => 'Please upload a clearer receipt.',
            ])
            ->assertStatus(200);
        $this->assertDatabaseHas('subscription_payments', ['id' => $paymentBId, 'status' => 're_upload_requested']);

        $reupload = $this->actingAs($this->studentUser, 'sanctum')
            ->post("/api/v1/payments/{$paymentBId}/re-upload", [
                'transaction_id' => $txB,
                'payment_method' => 'Telebirr',
                'payment_date'   => now()->format('Y-m-d'),
                'screenshot'     => $this->makeScreenshot(),
            ]);
        $reupload->assertStatus(200);
        $this->assertDatabaseHas('subscription_payments', ['id' => $paymentBId, 'status' => 'pending']);

        // ── Step 6: admin approves the final request ─────────────
        $approve = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentBId}/approve");
        $approve->assertStatus(200);

        $this->assertDatabaseHas('subscription_payments', ['id' => $paymentBId, 'status' => 'approved']);
        $this->assertDatabaseHas('approved_payments', ['payment_request_id' => $paymentBId]);

        $this->studentUser->refresh();
        $this->assertTrue($this->studentUser->is_premium, 'Premium must be active after the final approval.');

        // ── Step 7: audit trail covers every transition ──────────
        $this->assertDatabaseHas('payment_audit_logs', [
            'payment_id' => $paymentAId,
            'event'      => 'rejected',
        ]);
        $this->assertDatabaseHas('payment_audit_logs', [
            'payment_id' => $paymentBId,
            'event'      => 're_upload_requested',
        ]);
        $this->assertDatabaseHas('payment_audit_logs', [
            'payment_id' => $paymentBId,
            'event'      => 're_uploaded',
        ]);
        $this->assertDatabaseHas('payment_audit_logs', [
            'payment_id' => $paymentBId,
            'event'      => 'approved',
        ]);
    }

    /** @test */
    public function student_cannot_approve_or_read_another_students_payment()
    {
        // Student A creates a pending payment.
        $submitA = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-IDOR-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submitA->assertStatus(201);
        $paymentAId = $submitA->json('data.payment.id');

        // Student B (a different account).
        $studentB = $this->createUser('student');

        // B cannot approve A's payment (admin-only route → 403).
        $this->actingAs($studentB, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentAId}/approve")
            ->assertStatus(403);

        // B cannot read A's payment details (admin-only route → 403).
        $this->actingAs($studentB, 'sanctum')
            ->getJson("/api/v1/admin/payments/{$paymentAId}/details")
            ->assertStatus(403);

        // B cannot reject or request re-upload on A's payment.
        $this->actingAs($studentB, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentAId}/reject", ['admin_note' => 'not allowed'])
            ->assertStatus(403);
        $this->actingAs($studentB, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentAId}/request-re-upload", ['admin_note' => 'not allowed'])
            ->assertStatus(403);

        // B cannot re-upload A's payment (ownership guard → 404, not a 500,
        // and not a 403 that would reveal the payment exists).
        $this->actingAs($studentB, 'sanctum')
            ->post("/api/v1/payments/{$paymentAId}/re-upload", [
                'transaction_id' => 'TX-IDOR-B-' . uniqid(),
                'screenshot'     => $this->makeScreenshot(),
            ])
            ->assertStatus(404);

        // B's own lists must not leak A's payment.
        $myPayments = $this->actingAs($studentB, 'sanctum')->getJson('/api/v1/payments/my');
        $myPayments->assertStatus(200);
        $ids = collect($myPayments->json('data') ?? [])->pluck('id')->all();
        $this->assertNotContains($paymentAId, $ids, 'Student B must not see Student A\'s payment in their history.');

        $myPending = $this->actingAs($studentB, 'sanctum')->getJson('/api/v1/payments/my-pending');
        $myPending->assertStatus(200);
        $this->assertNotEquals($paymentAId, $myPending->json('data.id'), 'Student B must not receive Student A\'s pending payment.');

        // A's payment stays untouched: still pending, nothing approved.
        $this->assertDatabaseHas('subscription_payments', ['id' => $paymentAId, 'status' => 'pending']);
        $this->assertEquals(0, ApprovedPayment::where('payment_request_id', $paymentAId)->count());
    }

    /** @test */
    public function screenshot_url_is_not_exposed_to_other_students()
    {
        // Student A submits proof — response legitimately contains their OWN URL.
        $submitA = $this->actingAs($this->studentUser, 'sanctum')->post('/api/v1/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-SS-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submitA->assertStatus(201);
        $paymentAId = $submitA->json('data.payment.id');
        $ownUrl = $submitA->json('data.payment.screenshot_url');
        $this->assertNotNull($ownUrl, 'The owner must receive their own screenshot URL.');

        // Student B must not see A's payment or its screenshot URL anywhere.
        $studentB = $this->createUser('student');

        $myPayments = $this->actingAs($studentB, 'sanctum')->getJson('/api/v1/payments/my');
        $myPayments->assertStatus(200);
        $payload = json_encode($myPayments->json('data') ?? []);
        // The raw model serialization exposes the storage path (screenshot)
        // rather than the appended screenshot_url — assert the receipt is
        // absent under any URL form so the check is meaningful, not vacuous.
        // (B has zero payments, so the storage folder must not appear at all;
        // this is also immune to APP_URL config changing how Storage::url()
        // formats the URL.)
        $this->assertStringNotContainsString('payments/proofs', $payload, 'Student B must not see Student A\'s receipt storage path in their history.');
        $this->assertStringNotContainsString($ownUrl, $payload, 'Student B must not see Student A\'s screenshot URL in their history.');
        $this->assertStringNotContainsString((string) $paymentAId, $payload, 'Student B must not see Student A\'s payment id in their history.');

        $myPending = $this->actingAs($studentB, 'sanctum')->getJson('/api/v1/payments/my-pending');
        $myPending->assertStatus(200);
        $this->assertNotEquals($paymentAId, $myPending->json('data.id'));

        // B cannot pull A's receipt via the admin details endpoint.
        $this->actingAs($studentB, 'sanctum')
            ->getJson("/api/v1/admin/payments/{$paymentAId}/details")
            ->assertStatus(403);

        // Unauthenticated requests are rejected too. (forgetGuards() drops the
        // actingAs() user set earlier in this test so the request is truly anonymous.)
        $this->app['auth']->forgetGuards();
        $this->getJson("/api/v1/admin/payments/{$paymentAId}/details")->assertStatus(401);

        // The admin CAN see the receipt URL (legitimate privileged access).
        $details = $this->actingAs($this->adminUser, 'sanctum')
            ->getJson("/api/v1/admin/payments/{$paymentAId}/details");
        $details->assertStatus(200);
        $this->assertNotNull($details->json('data.receipt.screenshot_url'), 'Admin must be able to see the receipt screenshot URL.');
    }

    /** @test */
    public function legacy_approve_now_matches_v1_and_populates_approved_payments()
    {
        // Legacy flow: initiate → submit-proof → admin approve.
        $initiate = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/payments/initiate', [
            'plan_id' => $this->premiumPlan->id,
        ]);
        $initiate->assertStatus(201);
        $paymentId = $initiate->json('payment.id');

        $submit = $this->actingAs($this->studentUser, 'sanctum')->post('/api/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-LEGACY-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submit->assertStatus(201);
        $this->assertEquals($paymentId, $submit->json('payment.id'), 'Legacy submit-proof must reuse the initiated payment.');

        $approve = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/admin/payments/{$paymentId}/approve");
        $approve->assertStatus(200);

        // The legacy path must now produce the SAME artifacts as V1 — this is
        // the drift fix: previously legacy approve skipped ApprovedPayment,
        // making legacy-approved revenue invisible to the BI dashboard.
        $this->assertDatabaseHas('subscription_payments', [
            'id'     => $paymentId,
            'status' => 'approved',
        ]);
        $this->assertDatabaseHas('approved_payments', [
            'payment_request_id' => $paymentId,
            'user_id'            => $this->studentUser->id,
            'approved_by'        => $this->adminUser->id,
            'plan_name'          => $this->premiumPlan->name,
        ]);
        $this->assertDatabaseHas('subscriptions', [
            'user_id'                 => $this->studentUser->id,
            'subscription_payment_id' => $paymentId,
            'status'                  => 'active',
        ]);
        $this->assertDatabaseHas('payment_audit_logs', [
            'payment_id' => $paymentId,
            'event'      => 'approved',
        ]);

        $this->studentUser->refresh();
        $this->assertTrue($this->studentUser->is_premium, 'Legacy approval must activate premium.');

        // And the BI revenue endpoint must now count it (reads approved_payments).
        $revenue = $this->actingAs($this->adminUser, 'sanctum')
            ->getJson('/api/v1/admin/bi/dashboard/revenue');
        $revenue->assertStatus(200);
        $revenueData = $revenue->json('data') ?? $revenue->json();
        $this->assertGreaterThanOrEqual(
            (float) $this->premiumPlan->price,
            (float) ($revenueData['lifetime_revenue'] ?? 0),
            'Legacy-approved payment must appear in BI lifetime revenue.'
        );
    }

    /** @test */
    public function legacy_submit_proof_reuses_open_request_like_v1()
    {
        // initiate creates an open (pending) request; a second submit-proof
        // must attach to it rather than 409 / duplicate like the old legacy guard.
        $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/payments/initiate', [
            'plan_id' => $this->premiumPlan->id,
        ])->assertStatus(201);

        $tx = 'TX-LEGACY-REUSE-' . uniqid();
        $first = $this->actingAs($this->studentUser, 'sanctum')->post('/api/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => $tx,
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $first->assertStatus(201);
        $paymentId = $first->json('payment.id');

        // A second submission with a NEW reference while the first is still
        // pending must reuse the same open request (no duplicate row, no 409).
        $second = $this->actingAs($this->studentUser, 'sanctum')->post('/api/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'CBE Birr',
            'transaction_id'  => 'TX-LEGACY-REUSE-2-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $second->assertStatus(201);
        $this->assertEquals($paymentId, $second->json('payment.id'), 'Second legacy submit-proof must reuse the same open request.');

        $this->assertEquals(
            1,
            SubscriptionPayment::where('user_id', $this->studentUser->id)
                ->where('plan_id', $this->premiumPlan->id)->count(),
            'Repeated legacy submissions must not create duplicate rows.'
        );
    }

    /** @test */
    public function legacy_reject_records_reason_and_audit_like_v1()
    {
        $submit = $this->actingAs($this->studentUser, 'sanctum')->post('/api/payments/submit-proof', [
            'plan_id'         => $this->premiumPlan->id,
            'payment_method'  => 'Telebirr',
            'transaction_id'  => 'TX-LEGACY-REJ-' . uniqid(),
            'amount'          => $this->premiumPlan->price,
            'payment_date'    => now()->format('Y-m-d'),
            'screenshot'      => $this->makeScreenshot(),
        ]);
        $submit->assertStatus(201);
        $paymentId = $submit->json('payment.id');

        $reject = $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/admin/payments/{$paymentId}/reject", [
                'admin_note'       => 'Receipt does not match the account.',
                'rejection_reason' => 'payment_not_found',
            ]);
        $reject->assertStatus(200);

        $this->assertDatabaseHas('subscription_payments', [
            'id'               => $paymentId,
            'status'           => 'rejected',
            'admin_note'       => 'Receipt does not match the account.',
            'rejection_reason' => 'payment_not_found',
        ]);
        $this->assertDatabaseHas('payment_audit_logs', [
            'payment_id' => $paymentId,
            'event'      => 'rejected',
        ]);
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

    /** @test */
    public function initiate_is_idempotent_and_never_creates_duplicate_open_requests()
    {
        // First initiate creates an open (pending) request.
        $first = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/initiate', [
            'plan_id' => $this->premiumPlan->id,
        ]);
        $first->assertStatus(201);
        $paymentId = $first->json('data.payment.id');
        $this->assertNotNull($paymentId);

        // A second initiate while the first request is still open must return
        // the SAME payment (idempotent) — not a 500 from the unique index.
        $second = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/initiate', [
            'plan_id' => $this->premiumPlan->id,
        ]);
        $second->assertStatus(201);
        $this->assertEquals(
            $paymentId,
            $second->json('data.payment.id'),
            'Re-initiate while a request is open must reuse the open request.'
        );

        // Even after an admin requests a re-upload (status stays open),
        // initiate keeps reusing the same row.
        $this->actingAs($this->adminUser, 'sanctum')
            ->postJson("/api/v1/admin/payments/{$paymentId}/request-re-upload", [
                'admin_note' => 'Please upload a clearer receipt.',
            ])
            ->assertStatus(200);

        $third = $this->actingAs($this->studentUser, 'sanctum')->postJson('/api/v1/payments/initiate', [
            'plan_id' => $this->premiumPlan->id,
        ]);
        $third->assertStatus(201);
        $this->assertEquals(
            $paymentId,
            $third->json('data.payment.id'),
            'Initiate must also reuse a re_upload_requested request.'
        );

        $this->assertEquals(
            1,
            SubscriptionPayment::where('user_id', $this->studentUser->id)
                ->where('plan_id', $this->premiumPlan->id)->count(),
            'Idempotent initiate must never create duplicate open rows.'
        );
    }

    /** @test */
    public function duplicate_open_request_is_blocked_at_the_database_level()
    {
        // Insert the first OPEN row directly (bypassing the service layer).
        SubscriptionPayment::create([
            'user_id' => $this->studentUser->id,
            'plan_id' => $this->premiumPlan->id,
            'amount'  => $this->premiumPlan->price,
            'status'  => 'pending',
        ]);

        // A second OPEN row for the same (user, plan) must be rejected by the
        // partial unique index — the DB-level backstop for the submit race,
        // even if the application's row lock were somehow bypassed.
        try {
            SubscriptionPayment::create([
                'user_id' => $this->studentUser->id,
                'plan_id' => $this->premiumPlan->id,
                'amount'  => $this->premiumPlan->price,
                'status'  => 'pending',
            ]);
            $this->fail('Expected a unique-constraint violation for a second open request.');
        } catch (QueryException $e) {
            $this->assertStringContainsString('UNIQUE', strtoupper($e->getMessage()));
        }

        // Only ONE open row exists — the constraint did its job.
        $this->assertEquals(
            1,
            SubscriptionPayment::where('user_id', $this->studentUser->id)
                ->where('plan_id', $this->premiumPlan->id)
                ->whereIn('status', ['pending', 're_upload_requested'])->count()
        );

        // CLOSED rows are NOT constrained: renewals must keep working. An
        // approved row for the same (user, plan) does not conflict.
        SubscriptionPayment::create([
            'user_id'     => $this->studentUser->id,
            'plan_id'     => $this->premiumPlan->id,
            'amount'      => $this->premiumPlan->price,
            'status'      => 'approved',
            'admin_id'    => $this->adminUser->id,
            'approved_at' => now(),
        ]);

        $this->assertEquals(
            2,
            SubscriptionPayment::where('user_id', $this->studentUser->id)
                ->where('plan_id', $this->premiumPlan->id)->count(),
            'Approved rows must not be blocked by the open-request unique index.'
        );
    }
}
