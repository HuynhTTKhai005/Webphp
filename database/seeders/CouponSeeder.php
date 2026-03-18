<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $coupons = [
            [
                'code' => 'GIAM50K',
                'description' => 'Giảm 50.000đ cho đơn từ 300.000đ',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'min_order_total_amount_cents' => 300000,
                'max_discount_amount_cents' => null,
                'usage_limit' => 100,
                'used_count' => 0,
                'is_active' => true,
                'starts_at' => $now,
                'expires_at' => $now->copy()->addMonths(3),
            ],
            [
                'code' => 'GIAM20',
                'description' => 'Giảm 20% tối đa 100.000đ cho đơn từ 500.000đ',
                'discount_type' => 'percent',
                'discount_value' => 20,
                'min_order_total_amount_cents' => 500000,
                'max_discount_amount_cents' => 100000,
                'usage_limit' => 50,
                'used_count' => 0,
                'is_active' => true,
                'starts_at' => $now,
                'expires_at' => $now->copy()->addMonth(),
            ],
            [
                'code' => 'FREESHIP',
                'description' => 'Miễn phí vận chuyển cho đơn từ 200.000đ',
                'discount_type' => 'fixed',
                'discount_value' => 30000,
                'min_order_total_amount_cents' => 200000,
                'max_discount_amount_cents' => null,
                'usage_limit' => null,
                'used_count' => 0,
                'is_active' => true,
                'starts_at' => $now,
                'expires_at' => null,
            ],
        ];

        foreach ($coupons as $coupon) {
            DB::table('coupons')->updateOrInsert(
                ['code' => $coupon['code']],
                [
                    'description' => $coupon['description'],
                    'discount_type' => $coupon['discount_type'],
                    'discount_value' => $coupon['discount_value'],
                    'min_order_total_amount_cents' => $coupon['min_order_total_amount_cents'],
                    'max_discount_amount_cents' => $coupon['max_discount_amount_cents'],
                    'usage_limit' => $coupon['usage_limit'],
                    'used_count' => $coupon['used_count'],
                    'is_active' => $coupon['is_active'],
                    'starts_at' => $coupon['starts_at'],
                    'expires_at' => $coupon['expires_at'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
