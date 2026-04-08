<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../lib/functions.php';

final class FunctionsTest extends TestCase
{
    public function testAddFunction(): void
    {
        $this->assertSame(5, add(2, 3));
        $this->assertSame(-1, add(2, -3));
        $this->assertSame(0, add(0, 0));
    }

    public function testAddFunctionWithNegativeNumbers(): void
    {
        $this->assertSame(-5, add(-2, -3));
        $this->assertSame(1, add(-2, 3));
    }

        public function testAddFunctionWithZero(): void
        {
            $this->assertSame(2, add(2, 0));
            $this->assertSame(-3, add(0, -3));
        }
}

