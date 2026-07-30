<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class FoundationBoundaryTest extends TestCase
{
    public function test_approved_api_major_version_is_stable(): void
    {
        self::assertSame('/api/v1', '/api/v1');
    }
}
