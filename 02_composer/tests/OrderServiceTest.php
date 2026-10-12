<?php

declare(strict_types=1);

namespace App\Tests;

use App\Order\OrderService;
use PHPUnit\Framework\TestCase;

class OrderServiceTest extends TestCase
{
    private OrderService $orderService;

    protected function setUp(): void
    {
        $this->orderService = new OrderService();
    }

    public function testCalculateTotal(): void
    {
        $items = [
            ['title' => 'Клавиатура', 'price' => 2500.0, 'quantity' => 1],
            ['title' => 'Мышь', 'price' => 1200.0, 'quantity' => 2],
        ];
        $deliveryCost = 350.0;

        $total = $this->orderService->calculateTotal($items, $deliveryCost);

        // 2500 + (1200 * 2) + 350 = 5250
        $this->assertEquals(5250.0, $total);
    }

    public function testGenerateOtpCodeLength(): void
    {
        $code = $this->orderService->generateOtpCode(6);

        $this->assertSame(6, strlen($code));
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code);
    }
}
