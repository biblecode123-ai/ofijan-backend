<?php

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class GoogleOAuthAttributionStateTest extends TestCase
{
    public function test_google_callback_rejects_state_not_bound_to_the_initiating_browser(): void
    {
        $state = str_repeat('a', 64);
        $wrongBrowserState = str_repeat('b', 64);

        $response = $this->withCookie('ofijan_google_oauth_state', Crypt::encryptString($wrongBrowserState))
            ->get('/api/v1/auth/google/callback?state='.$state);

        $response->assertStatus(302);
        $this->assertStringContainsString(
            'google_auth_state_invalid',
            (string) $response->headers->get('Location')
        );
    }

    public function test_google_callback_rejects_expired_state_even_when_browser_cookie_matches(): void
    {
        $state = str_repeat('c', 64);

        $response = $this->withCookie('ofijan_google_oauth_state', Crypt::encryptString($state))
            ->get('/api/v1/auth/google/callback?state='.$state);

        $response->assertStatus(302);
        $this->assertStringContainsString(
            'google_auth_state_expired',
            (string) $response->headers->get('Location')
        );
    }
}
