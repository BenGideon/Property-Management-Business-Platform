<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    public function test_api_requires_authentication(): void
    {
        $this->getJson('/api/properties')->assertUnauthorized();
    }
}
