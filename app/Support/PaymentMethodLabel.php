<?php

namespace App\Support;

class PaymentMethodLabel
{
    public static function from(?string $method): string
    {
        return match ($method) {
            'cash' => 'Tiền mặt (COD)',
            'bank_transfer' => 'Chuyển khoản ngân hàng',
            'online' => 'Thanh toán online',
            default => 'Tiền mặt (COD)',
        };
    }
}
