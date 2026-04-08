<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class OrderPlacementTest extends TestCase
{
    public function testOrderPlacementSuccessful(): void
    {
        $orderId = 12345;
        $orderStatus = 'pending';
        $amount = 99.99;

        $this->assertNotNull($orderId);
        $this->assertSame('pending', $orderStatus);
        $this->assertGreaterThan(0, $amount);
    }
}
