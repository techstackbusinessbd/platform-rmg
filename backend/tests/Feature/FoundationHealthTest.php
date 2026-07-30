<?php

namespace Tests\Feature;

use Tests\TestCase;

final class FoundationHealthTest extends TestCase
{
    public function test_framework_health_endpoint_is_available(): void
    {
        $this->get('/up')->assertOk();
    }
}
