@extends('layouts.sincay')

@push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/cart.css') }}">
@endpush

@section('content')
<section class="titles text-center text-white"
        style="background: url({{ asset('assets/images/bgintro.png') }}) center/cover no-repeat; min-height: 320px;">
        <div class="container">
            <h2 class="tit">{{ 'Thanh toán' }}</h2>
        </div>
    </section>
    <div class="container pb-5 checkout-spacing checkout-page">
        <form action="{{ route('checkout') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>{{ 'Họ và tên' }} <span class="text-danger">*</span></label>
                        <input type="text" name="shipping_name" class="form-control"
                            value="{{ old('shipping_name', auth()->user()->full_name ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label>{{ 'Số điện thoại' }} <span class="text-danger">*</span></label>
                        <input type="text" name="shipping_phone" class="form-control"
                            value="{{ old('shipping_phone', auth()->user()->phone ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label>{{ 'Địa chỉ giao hàng' }} <span class="text-danger">*</span></label>
                        <textarea name="shipping_address" class="form-control" rows="3" required>{{ old('shipping_address', $defaultAddressText ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>{{ 'Ghi chú' }}</label>
                        <textarea name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="order-summary mb-4">
                        <h4 class="mb-4">
                            <i class="fas fa-shopping-cart text-primary mr-2"></i>
                            {{ 'Tóm tắt đơn hàng' }}
                        </h4>

                        <div class="summary-item d-flex justify-content-between mb-2 pb-3">
                            <span>{{ 'Tạm tính' }}:</span>
                            <span>{{ number_format($subtotalCents ?? 0) }} đ</span>
                        </div>

                        @if (($discountCents ?? 0) > 0)
                            <div class="summary-item d-flex justify-content-between mb-2 text-success pb-3">
                                <span>{{ 'Giảm giá' }}:</span>
                                <span>-{{ number_format($discountCents) }} đ</span>
                            </div>
                        @endif

                        <div class="summary-item d-flex justify-content-between mb-2 pb-3">
                            <span>{{ 'Phí giao hàng' }}:</span>
                            <span>{{ number_format($shippingFeeCents ?? 0) }} đ</span>
                        </div>

                        <div class="summary-item d-flex justify-content-between mb-2 pb-3">
                            <span>{{ 'VAT' }}:</span>
                            <span>{{ number_format($vatCents ?? 0) }} đ</span>
                        </div>

                        <hr>

                        <div class="summary-item d-flex justify-content-between mb-3 fw-bold pb-3">
                            <span>{{ 'Tổng cộng' }}:</span>
                            <span class="text-danger">{{ number_format($totalCents ?? 0) }} đ</span>
                        </div>
                    </div>

                    <h4 class="mb-4">
                        <i class="fas fa-credit-card text-primary mr-2"></i>
                        {{ 'Phương thức thanh toán' }}
                    </h4>

                    <div class="payment-methods-list">
                        <label class="payment-method-item d-flex align-items-center p-3 mb-3 border rounded cursor-pointer {{ old('payment_method', 'cash') == 'cash' ? 'border-primary bg-light' : 'border-secondary' }}">
                            <input type="radio" name="payment_method" value="cash" class="form-check-input me-3"
                                {{ old('payment_method', 'cash') == 'cash' ? 'checked' : '' }} required>
                            <div class="d-flex align-items-center w-100">
                                <i class="fas fa-money-bill-wave fa-2x text-success me-3"></i>
                                <div>
                                    <strong>{{ 'Tiền mặt (COD)' }}</strong>
                                    <p class="text-muted mb-0 small pt-3">{{ 'Thanh toán khi nhận hàng.' }}</p>
                                </div>
                            </div>
                        </label>

                        <label class="payment-method-item d-flex align-items-center p-3 mb-3 border rounded cursor-pointer {{ old('payment_method', 'cash') == 'bank_transfer' ? 'border-primary bg-light' : 'border-secondary' }}">
                            <input type="radio" name="payment_method" value="bank_transfer" class="form-check-input me-3"
                                {{ old('payment_method', 'cash') == 'bank_transfer' ? 'checked' : '' }} required>
                            <div class="d-flex align-items-center w-100">
                                <i class="fas fa-university fa-2x text-primary me-3"></i>
                                <div>
                                    <strong>{{ 'Chuyển khoản ngân hàng' }}</strong>
                                    <p class="text-muted mb-0 small pt-3">{{ 'Chuyển khoản trước khi giao hàng.' }}</p>
                                </div>
                            </div>
                        </label>

                        <label class="payment-method-item d-flex align-items-center p-3 mb-3 border rounded cursor-pointer {{ old('payment_method', 'cash') == 'online' ? 'border-primary bg-light' : 'border-secondary' }}">
                            <input type="radio" name="payment_method" value="online" class="form-check-input me-3"
                                {{ old('payment_method', 'cash') == 'online' ? 'checked' : '' }} required>
                            <div class="d-flex align-items-center w-100">
                                <i class="fas fa-mobile-alt fa-2x text-info me-3"></i>
                                <div>
                                    <strong>{{ 'Thanh toán online' }}</strong>
                                    <p class="text-muted mb-0 small pt-3">{{ 'Thanh toán trực tuyến qua cổng thanh toán.' }}</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="col-12 mt-3 checkout-actions">
                    <button type="submit" class="btn btn-primary btn-lg btn-block btn-checkout-primary">{{ 'Xác nhận đặt hàng' }}</button>
                    <a href="{{ route('cart') }}" class="btn btn-secondary btn-block">{{ 'Quay lại giỏ hàng' }}</a>
                </div>
            </div>
        </form>
    </div>
@endsection