<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthRoutingTest extends TestCase
{
    public function test_login_url_can_be_opened_directly(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_login_form_uses_https_action_behind_trusted_proxy(): void
    {
        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.1',
            'HTTP_HOST' => 'track-alumni.test',
            'HTTP_X_FORWARDED_HOST' => 'track-alumni.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])->get('http://track-alumni.test/login');

        $response->assertOk();
        $response->assertSee('action="https://track-alumni.test/login"', false);
    }
}
