<?php

declare(strict_types=1);

namespace App\Order;

class OrderService
{
    /**
     * Расчет суммарной стоимости заказа с учетом доставки
     */
    public function calculateTotal(array $items, float $deliveryCost): float
    {
        $sum = 0.0;
        foreach ($items as $item) {
            $sum += ($item['price'] ?? 0.0) * ($item['quantity'] ?? 1);
        }

        return round($sum + $deliveryCost, 2);
    }

    /**
     * Генерация разового SMS-кода подтверждения заказа
     */
    public function generateOtpCode(int $length = 6): string
    {
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= random_int(0, 9);
        }

        return $code;
    }
}
