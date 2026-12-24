<?php

namespace Tests\Unit;

use App\Models\Part;
use PHPUnit\Framework\TestCase;

class PartStockTest extends TestCase
{
    public function test_reorder_quantity_changes_with_stock_levels(): void
    {
        $part = new Part();
        $part->minimum_stock = 6;

        $part->quantity = 0;
        $this->assertSame(6, $part->reorderQuantity());

        $part->quantity = 2;
        $this->assertSame(4, $part->reorderQuantity());

        $part->quantity = 6;
        $this->assertSame(0, $part->reorderQuantity());

        $part->quantity = 8;
        $this->assertSame(0, $part->reorderQuantity());
    }

    public function test_zero_minimum_does_not_trigger_a_reorder(): void
    {
        $part = new Part();
        $part->quantity = 0;
        $part->minimum_stock = 0;

        $this->assertSame(0, $part->reorderQuantity());
    }
}
