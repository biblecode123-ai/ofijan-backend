<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Role;
use App\Models\User;
use App\Notifications\ContactMessageReceivedNotification;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Public "Contact us" form (POST /api/v1/contact) and the admin list.
 *
 * The full migration set does not run on SQLite, so this test builds only
 * the tables it needs (roles, users, personal_access_tokens) and runs the
 * contact_messages migration itself. Run with:
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php vendor/bin/phpunit tests/Feature/ContactMessageTest.php
 */
class ContactMessageTest extends TestCase
{
    use DatabaseTransactions;

    private string $url = '/api/v1/contact';

    private string $adminUrl = '/api/v1/admin/contact-messages';

    protected function setUp(): void
    {
        parent::setUp();

        $this->createMinimalSchema();
        config(['mail.contact.notify_address' => null]);
    }

    private function createMinimalSchema(): void
    {
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->boolean('email_verified')->default(false);
                $table->string('password');
                $table->string('role')->nullable();
                $table->unsignedBigInteger('role_id')->nullable();
                $table->boolean('is_active')->default(true);
                $table->boolean('is_premium')->default(false);
                $table->string('telegram_username')->nullable();
                $table->string('telegram_chat_id')->nullable();
                $table->rememberToken();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->morphs('tokenable');
                $table->string('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('contact_messages')) {
            $migration = require database_path('migrations/2026_12_16_000002_create_contact_messages_table.php');
            $migration->up();
        }

        foreach (['admin' => 'Administrator', 'student' => 'Student'] as $slug => $name) {
            Role::query()->firstOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }

    private function user(string $roleSlug): User
    {
        return User::factory()->create([
            'role_id' => Role::query()->where('slug', $roleSlug)->value('id'),
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Abebe Kebede',
            'email' => 'abebe@example.com',
            'subject' => 'Exit exam question',
            'message' => 'Hello, I have a question about the practice tests.',
        ], $overrides);
    }

    public function test_guest_message_is_stored_without_user(): void
    {
        $this->postJson($this->url, $this->payload(), ['User-Agent' => 'TestAgent/1.0'])
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonMissingPath('data');

        $row = ContactMessage::query()->sole();
        $this->assertSame('Abebe Kebede', $row->name);
        $this->assertSame('abebe@example.com', $row->email);
        $this->assertSame('Exit exam question', $row->subject);
        $this->assertNull($row->user_id);
        $this->assertSame('new', $row->fresh()->status);
        $this->assertSame('TestAgent/1.0', $row->user_agent);
        $this->assertSame(64, strlen((string) $row->ip_hash));
        $this->assertNotSame('127.0.0.1', $row->ip_hash);
    }

    public function test_subject_is_optional(): void
    {
        $this->postJson($this->url, $this->payload(['subject' => null]))->assertStatus(201);

        $this->assertNull(ContactMessage::query()->sole()->subject);
    }

    public function test_signed_in_sender_gets_user_id_attached(): void
    {
        $student = $this->user('student');
        $token = $student->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson($this->url, $this->payload())
            ->assertStatus(201);

        $this->assertSame($student->id, ContactMessage::query()->sole()->user_id);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->postJson($this->url, [
            'name' => str_repeat('a', 101),
            'email' => 'not-an-email',
            'subject' => str_repeat('s', 151),
            'message' => 'too short',
        ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        $this->postJson($this->url, $this->payload(['message' => str_repeat('m', 5001)]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);

        $this->postJson($this->url, [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_honeypot_is_accepted_silently_and_dropped(): void
    {
        config(['mail.contact.notify_address' => 'support@example.test']);
        Notification::fake();

        $this->postJson($this->url, $this->payload(['website' => 'http://spam.example']))
            ->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertSame(0, ContactMessage::query()->count());
        Notification::assertNothingSent();
    }

    public function test_support_is_notified_when_address_is_configured(): void
    {
        config(['mail.contact.notify_address' => 'support@example.test']);
        Notification::fake();

        $this->postJson($this->url, $this->payload())->assertStatus(201);

        Notification::assertSentOnDemand(
            ContactMessageReceivedNotification::class,
            function ($notification, $channels, $notifiable) {
                return $notifiable->routes['mail'] === 'support@example.test'
                    && $notification->contactMessage->email === 'abebe@example.com';
            }
        );
    }

    public function test_no_mail_when_address_is_not_configured(): void
    {
        Notification::fake();

        $this->postJson($this->url, $this->payload())->assertStatus(201);

        Notification::assertNothingSent();
        $this->assertSame(1, ContactMessage::query()->count());
    }

    public function test_mail_failure_does_not_fail_the_request(): void
    {
        config(['mail.contact.notify_address' => 'support@example.test']);
        Notification::shouldReceive('route')->andThrow(new \RuntimeException('queue down'));

        $this->postJson($this->url, $this->payload())->assertStatus(201);

        $this->assertSame(1, ContactMessage::query()->count());
    }

    public function test_sender_is_throttled_after_five_per_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson($this->url, $this->payload())->assertStatus(201);
        }

        $this->postJson($this->url, $this->payload())->assertStatus(429);
        $this->assertSame(5, ContactMessage::query()->count());
    }

    public function test_admin_can_list_and_mark_handled(): void
    {
        $this->postJson($this->url, $this->payload(['email' => 'first@example.com']))->assertStatus(201);
        $this->postJson($this->url, $this->payload(['email' => 'second@example.com']))->assertStatus(201);
        $first = ContactMessage::query()->where('email', 'first@example.com')->sole();

        $admin = $this->user('admin');

        $this->actingAs($admin, 'sanctum')->getJson($this->adminUrl)
            ->assertOk()
            ->assertJsonPath('meta.pagination.total', 2)
            ->assertJsonMissingPath('data.0.ip_hash');

        $this->actingAs($admin, 'sanctum')->postJson("{$this->adminUrl}/{$first->id}/handled")
            ->assertOk()
            ->assertJsonPath('data.status', 'handled');

        $this->assertNotNull($first->fresh()->handled_at);

        $this->actingAs($admin, 'sanctum')->getJson($this->adminUrl . '?status=new')
            ->assertOk()
            ->assertJsonPath('meta.pagination.total', 1)
            ->assertJsonPath('data.0.email', 'second@example.com');

        $this->actingAs($admin, 'sanctum')->postJson("{$this->adminUrl}/999999/handled")
            ->assertStatus(404);
    }

    public function test_admin_endpoints_reject_guests_and_students(): void
    {
        $this->getJson($this->adminUrl)->assertStatus(401);

        $this->actingAs($this->user('student'), 'sanctum')->getJson($this->adminUrl)
            ->assertStatus(403);
    }
}
