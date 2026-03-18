<?php

namespace App\Contracts;

use App\Models\Coupon;
use App\Models\Product;

interface CartContract
{
    public function items(): array;

    public function hasItems(): bool;

    public function addProduct(Product $product, int $spicyLevel = 0): void;

    public function updateQuantity(int|string $productId, string $action): void;

    public function remove(int|string $productId): bool;

    public function clear(): void;

    public function subtotal(?array $customItems = null): int;

    public function coupon(): ?Coupon;

    public function applyCouponByCode(string $code): ?Coupon;

    public function removeCoupon(): void;

    public function summary(?array $customItems = null): array;

    public function syncAfterLogin(int $userId): void;
}
