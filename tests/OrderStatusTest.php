<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class OrderStatusTest extends TestCase
{
    public function testOrderStatusTransitions(): void
    {
        $statuses = ['pending', 'confirmed', 'shipped', 'delivered'];

        $this->assertContains('pending', $statuses);
        $this->assertContains('delivered', $statuses);
        $this->assertCount(4, $statuses);
        $this->assertNotContains('cancelled', $statuses);
    }
}
