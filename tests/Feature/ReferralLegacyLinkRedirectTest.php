<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReferralLegacyLinkRedirectTest extends TestCase
{
    public function test_legacy_referral_url_redirects_to_frontend_registration(): void
    {
        config(['app.frontend_url' => 'https://ofijan.com']);

        $this->get('/referral/register?code=OLDREF123')
            ->assertRedirect('https://ofijan.com/register?ref=OLDREF123');
    }

    public function test_legacy_referral_url_without_code_redirects_to_registration(): void
    {
        config(['app.frontend_url' => 'https://ofijan.com']);

        $this->get('/referral/register')
            ->assertRedirect('https://ofijan.com/register');
    }
}
