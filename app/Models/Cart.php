<?php

namespace App\Models;

use App\Contracts\CartContract;
use Carbon\Carbon;

class Cart implements CartContract
{
    private const CART_SESSION_KEY = 'cart';

    private const CART_BOOTSTRAPPED_SESSION_KEY = 'cart_bootstrapped';

    private const COUPON_ID_SESSION_KEY = 'coupon_id';

    private const COUPON_LEGACY_SESSION_KEY = 'coupon';

    private const FREE_SHIP_THRESHOLD = 200000;

    private const SHIPPING_FEE = 30000;

    private const VAT_RATE = 0.1;

    public function items(): array
    {
        $this->bootstrapFromPersistentStorage();

        return session(self::CART_SESSION_KEY, []);
    }

    public function hasItems(): bool
    {
        return ! empty($this->items());
    }

    public function addProduct(Product $product, int $spicyLevel = 0): void
    {
        $cart = $this->items();
        $key = (string) $product->id;

        if (isset($cart[$key])) {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key] = [
                'name' => $product->name,
                'base_price_cents' => (int) $product->base_price_cents,
                'quantity' => 1,
                'image_url' => $product->image_url,
                'spicy_level' => $spicyLevel,
            ];
        }

        $this->storeCart($cart);
    }

    public function updateQuantity(int|string $productId, string $action): void
    {
        $cart = $this->items();
        $key = (string) $productId;

        if (! isset($cart[$key])) {
            return;
        }

        if ($action === 'increase') {
            $cart[$key]['quantity']++;
        } elseif ($action === 'decrease') {
            $cart[$key]['quantity']--;
            if ((int) $cart[$key]['quantity'] <= 0) {
                unset($cart[$key]);
            }
        }

        $this->storeCart($cart);
    }

    public function remove(int|string $productId): bool
    {
        $cart = $this->items();
        $key = (string) $productId;

        if (! isset($cart[$key])) {
            return false;
        }

        unset($cart[$key]);
        $this->storeCart($cart);

        return true;
    }

    public function clear(): void
    {
        session()->forget(self::CART_SESSION_KEY);
        $this->persistForAuthenticatedUser([], $this->couponId());
    }

    public function subtotal(?array $customItems = null): int
    {
        $subtotal = 0;
        $items = $customItems !== null ? $customItems : $this->items();

        foreach ($items as $item) {
            $subtotal += ((int) ($item['base_price_cents'] ?? 0)) * ((int) ($item['quantity'] ?? 0));
        }

        return $subtotal;
    }

    public function coupon(): ?Coupon
    {
        $couponId = $this->couponId();

        if ($couponId > 0) {
            return Coupon::find($couponId);
        }

        $legacyCoupon = session(self::COUPON_LEGACY_SESSION_KEY);
        if ($legacyCoupon instanceof Coupon) {
            session([self::COUPON_ID_SESSION_KEY => $legacyCoupon->id]);
            session()->forget(self::COUPON_LEGACY_SESSION_KEY);
            $this->persistForAuthenticatedUser($this->items(), (int) $legacyCoupon->id);

            return Coupon::find($legacyCoupon->id);
        }

        return null;
    }

    public function applyCouponByCode(string $code): ?Coupon
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', Carbon::now());
            })
            ->first();

        if (! $coupon) {
            return null;
        }

        $subtotal = $this->subtotal();
        if ($coupon->min_order_total_amount_cents && $subtotal < (int) $coupon->min_order_total_amount_cents) {
            return null;
        }

        session([self::COUPON_ID_SESSION_KEY => $coupon->id]);
        session()->forget(self::COUPON_LEGACY_SESSION_KEY);
        $this->persistForAuthenticatedUser($this->items(), (int) $coupon->id);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        session()->forget([self::COUPON_ID_SESSION_KEY, self::COUPON_LEGACY_SESSION_KEY]);
        $this->persistForAuthenticatedUser($this->items(), null);
    }

    public function summary(?array $customItems = null): array
    {
        $subtotalCents = $this->subtotal($customItems);
        $coupon = $this->coupon();
        $discountCents = 0;

        if ($coupon) {
            if ($coupon->discount_type === 'percent') {
                $discountCents = (int) round($subtotalCents * ((float) $coupon->discount_value) / 100);
                if ($coupon->max_discount_amount_cents) {
                    $discountCents = min($discountCents, (int) $coupon->max_discount_amount_cents);
                }
            } else {
                $discountCents = (int) $coupon->discount_value;
            }
            $discountCents = min($discountCents, $subtotalCents);
        }

        $afterDiscountCents = $subtotalCents - $discountCents;
        $vatCents = (int) round($afterDiscountCents * self::VAT_RATE);
        $isFreeShip = $subtotalCents >= self::FREE_SHIP_THRESHOLD;
        $shippingFeeCents = $isFreeShip ? 0 : self::SHIPPING_FEE;
        $totalCents = $afterDiscountCents + $vatCents + $shippingFeeCents;
        $progressPercent = self::FREE_SHIP_THRESHOLD > 0
            ? min(100, ($subtotalCents / self::FREE_SHIP_THRESHOLD) * 100)
            : 100;

        return [
            'subtotal' => $subtotalCents,
            'discount' => $discountCents,
            'after_discount' => $afterDiscountCents,
            'vat' => $vatCents,
            'shipping_fee' => $shippingFeeCents,
            'total' => $totalCents,
            'free_ship_threshold' => self::FREE_SHIP_THRESHOLD,
            'is_free_ship' => $isFreeShip,
            'progress_percent' => $progressPercent,
            'remaining_for_free_ship' => max(0, self::FREE_SHIP_THRESHOLD - $subtotalCents),
        ];
    }

    public function syncAfterLogin(int $userId): void
    {
        $dbCart = UserCart::query()->where('user_id', $userId)->first();
        $sessionItems = session(self::CART_SESSION_KEY, []);
        $sessionCouponId = $this->couponId();

        if (! $dbCart) {
            if (! empty($sessionItems) || $sessionCouponId) {
                UserCart::query()->create([
                    'user_id' => $userId,
                    'items' => $sessionItems,
                    'coupon_id' => $sessionCouponId,
                ]);
            }

            session([self::CART_BOOTSTRAPPED_SESSION_KEY => true]);

            return;
        }

        $dbItems = is_array($dbCart->items) ? $dbCart->items : [];
        $mergedItems = $this->mergeItems($dbItems, $sessionItems);

        $couponId = $sessionCouponId ?: (int) ($dbCart->coupon_id ?? 0);
        if ($couponId > 0) {
            session([self::COUPON_ID_SESSION_KEY => $couponId]);
        }

        session([
            self::CART_SESSION_KEY => $mergedItems,
            self::CART_BOOTSTRAPPED_SESSION_KEY => true,
        ]);

        $dbCart->update([
            'items' => $mergedItems,
            'coupon_id' => $couponId ?: null,
        ]);
    }

    private function storeCart(array $cart): void
    {
        session([self::CART_SESSION_KEY => $cart]);
        $this->persistForAuthenticatedUser($cart, $this->couponId());
    }

    private function bootstrapFromPersistentStorage(): void
    {
        if (! auth()->check()) {
            return;
        }

        if (session(self::CART_BOOTSTRAPPED_SESSION_KEY, false)) {
            return;
        }

        $userId = (int) auth()->id();
        $dbCart = UserCart::query()->where('user_id', $userId)->first();
        $sessionItems = session(self::CART_SESSION_KEY, []);

        if (! $dbCart) {
            if (! empty($sessionItems) || $this->couponId()) {
                $this->persistForAuthenticatedUser($sessionItems, $this->couponId());
            }
            session([self::CART_BOOTSTRAPPED_SESSION_KEY => true]);

            return;
        }

        $dbItems = is_array($dbCart->items) ? $dbCart->items : [];
        $finalItems = empty($sessionItems)
            ? $dbItems
            : $this->mergeItems($dbItems, $sessionItems);

        session([
            self::CART_SESSION_KEY => $finalItems,
            self::CART_BOOTSTRAPPED_SESSION_KEY => true,
        ]);

        if (! $this->couponId() && $dbCart->coupon_id) {
            session([self::COUPON_ID_SESSION_KEY => (int) $dbCart->coupon_id]);
        }

        $this->persistForAuthenticatedUser($finalItems, $this->couponId() ?: (int) ($dbCart->coupon_id ?? 0));
    }

    private function mergeItems(array $dbItems, array $sessionItems): array
    {
        if (empty($dbItems)) {
            return $sessionItems;
        }

        if (empty($sessionItems)) {
            return $dbItems;
        }

        $merged = $dbItems;

        foreach ($sessionItems as $productId => $item) {
            $key = (string) $productId;

            if (isset($merged[$key])) {
                $merged[$key]['quantity'] = (int) ($merged[$key]['quantity'] ?? 0) + (int) ($item['quantity'] ?? 0);
                $merged[$key]['name'] = $item['name'] ?? ($merged[$key]['name'] ?? '');
                $merged[$key]['base_price_cents'] = (int) ($item['base_price_cents'] ?? ($merged[$key]['base_price_cents'] ?? 0));
                $merged[$key]['image_url'] = $item['image_url'] ?? ($merged[$key]['image_url'] ?? null);
                $merged[$key]['spicy_level'] = (int) ($item['spicy_level'] ?? ($merged[$key]['spicy_level'] ?? 0));

                continue;
            }

            $merged[$key] = $item;
        }

        return $merged;
    }

    private function persistForAuthenticatedUser(array $items, ?int $couponId): void
    {
        if (! auth()->check()) {
            return;
        }

        UserCart::query()->updateOrCreate(
            ['user_id' => (int) auth()->id()],
            [
                'items' => $items,
                'coupon_id' => $couponId ?: null,
            ]
        );
    }

    private function couponId(): int
    {
        return (int) session(self::COUPON_ID_SESSION_KEY, 0);
    }
}
