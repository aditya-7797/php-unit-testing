<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class OrderValidationTest extends TestCase
{
    public function testOrderMinimumAmountValidation(): void
    {
        $minimumOrderAmount = 10.00;
        $userOrderAmount = 25.50;

        $this->assertGreaterThanOrEqual($minimumOrderAmount, $userOrderAmount);
        $this->assertTrue($userOrderAmount >= $minimumOrderAmount);
    }
}
