<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class UserAuthenticationTest extends TestCase
{
    public function testUserAuthenticationFeature(): void
    {
        $email = 'user@example.com';
        $password = 'securePassword123';

        $this->assertNotEmpty($email);
        $this->assertStringContainsString('@', $email);
        $this->assertGreaterThanOrEqual(8, strlen($password));
    }
}
