<div class="cart-summary" id="cart-summary" data-free-ship-threshold="{{ (int) ($summary['free_ship_threshold'] ?? 0) }}"
    data-shipping-fee-default="30000" data-vat-rate="0.1" data-discount-type="{{ $coupon?->discount_type ?? '' }}"
    data-discount-value="{{ (int) ($coupon?->discount_value ?? 0) }}"
    data-discount-max="{{ (int) ($coupon?->max_discount_amount_cents ?? 0) }}"
    data-discount-min="{{ (int) ($coupon?->min_order_total_amount_cents ?? 0) }}">
    <div class="summary-header">
        <i class="fas fa-receipt"></i>
        <h3>{{ __('frontend.cart.summary_title') }}</h3>
    </div>

    <div class="summary-rows">
        <div class="summary-row">
            <span class="label">{{ __('frontend.cart.subtotal') }}</span>
            <span class="value" id="summary-subtotal">{{ number_format($summary['subtotal']) }}đ</span>
        </div>

        <div class="summary-row">
            <span class="label">{{ __('frontend.cart.shipping') }}</span>
            <span class="value free-shipping" id="summary-shipping">
                @if ($summary['is_free_ship'])
                    <i class="fas fa-check-circle"></i> {{ __('frontend.cart.free_shipping') }}
                @else
                    {{ number_format($summary['shipping_fee']) }}đ
                @endif
            </span>
        </div>

        <div class="summary-row text-success" id="discount-row" @if ($summary['discount'] <= 0) style="display: none;" @endif>
            <span class="label">{{ __('frontend.cart.discount') }}
                @if ($coupon)
                    ({{ strtoupper($coupon->code) }})
                @endif
            </span>
            <span class="value" id="summary-discount">- {{ number_format($summary['discount']) }}đ</span>
        </div>

        <div class="summary-row">
            <span class="label">{{ __('frontend.cart.vat') }}</span>
            <span class="value" id="summary-vat">{{ number_format($summary['vat']) }}đ</span>
        </div>

        <div class="summary-row total">
            <span class="label">{{ __('frontend.cart.total') }}</span>
            <span class="value" id="summary-total">{{ number_format($summary['total']) }}đ</span>
        </div>
    </div>

    <div class="shipping-progress-container">
        <div class="progress-text">
            <span id="free-ship-message">
                @if ($summary['is_free_ship'])
                    <strong class="text-success">{{ __('frontend.cart.free_ship_reached') }}</strong>
                @else
                    {{ __('frontend.cart.free_ship_left', ['amount' => number_format($summary['remaining_for_free_ship']).'đ']) }}
                @endif
            </span>
            <span id="free-ship-percent">{{ round($summary['progress_percent']) }}%</span>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" id="free-ship-progress" style="width: {{ $summary['progress_percent'] }}%"></div>
        </div>
    </div>

    <div class="promo-section">
        <div class="promo-header">
            <i class="fas fa-tag"></i>
            <h4>{{ __('frontend.cart.coupon_title') }}</h4>
        </div>

        @if ($coupon)
            <div class="alert alert-success mt-3 d-flex justify-content-between align-items-center p-2">
                <div>
                    <strong>{{ strtoupper($coupon->code) }}</strong>
                    <small class="d-block">
                        {{ __('frontend.cart.discount') }}
                        {{ $coupon->discount_type == 'percent'
                            ? $coupon->discount_value . '%'
                            : number_format($coupon->discount_value) . 'đ' }}
                    </small>
                </div>
                <form action="{{ route('cart.removeCoupon') }}" method="POST" style="margin: 0;" class="js-cart-form">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger py-1 px-2">{{ __('frontend.cart.coupon_remove') }}</button>
                </form>
            </div>
        @else
            <form action="{{ route('cart.applyCoupon') }}" method="POST" class="promo-input-group mt-3 js-cart-form">
                @csrf
                <input type="text" name="coupon_code" class="promo-input" placeholder="{{ __('frontend.cart.coupon_input') }}"
                    value="{{ old('coupon_code') }}" required>
                <button type="submit" class="apply-btn px-3">{{ __('frontend.cart.coupon_apply') }}</button>
            </form>
        @endif
    </div>

    <a href="{{ route('checkout') }}" id="btn-checkout" class="checkout-btn"> <i class="fas fa-lock"></i>
        {{ __('frontend.cart.secure_checkout') }}
    </a>

    <div class="payment-methods">
        <div class="payment-method"><i class="fab fa-cc-visa"></i></div>
        <div class="payment-method"><i class="fab fa-cc-mastercard"></i></div>
        <div class="payment-method"><i class="fab fa-cc-paypal"></i></div>
        <div class="payment-method"><i class="fas fa-qrcode"></i></div>
    </div>
</div>