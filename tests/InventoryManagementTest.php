<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class InventoryManagementTest extends TestCase
{
    public function testInventoryManagement(): void
    {
        $inventory = [
            'laptop' => 15,
            'mouse' => 45,
            'keyboard' => 32,
        ];

        $this->assertArrayHasKey('laptop', $inventory);
        $this->assertArrayNotHasKey('monitor', $inventory);
        $this->assertGreaterThan(10, $inventory['laptop']);
        $this->assertIsArray($inventory);
    }
}
