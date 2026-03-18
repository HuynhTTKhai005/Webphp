@extends('layouts.sincay')

@section('title', __('frontend.orders.detail_title'))

@section('content')
    <section class="titles text-center text-white"
        style="background: url({{ asset('assets/images/bgintro.png') }}) center/cover no-repeat; min-height: 320px;">
        <div class="container">
            <h2 class="tit">{{ __('frontend.orders.detail_title') }}</h2>
        </div>
    </section>

    <section class="section-mainmenu p-t-110 p-b-70">
        <div class="container">
            <div class="mb-4 d-flex gap-2" id="order-actions" data-order-id="{{ $order->id }}">
                <a href="{{ route('my-orders') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> {{ __('frontend.orders.back_to_orders') }}
                </a>
                @if (in_array($order->status, ['pending', 'confirmed'], true))
                    <form action="{{ route('my-orders.cancel', $order) }}" method="POST" class="js-cancel-order-form"
                        data-order-id="{{ $order->id }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-danger">{{ __('frontend.orders.cancel_request') }}</button>
                    </form>
                @endif
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4"><strong>{{ __('frontend.orders.code') }}:</strong>
                    {{ $order->order_number ?? '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="col-md-4"><strong>{{ __('frontend.orders.date') }}:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                <div class="col-md-4"><strong>{{ __('frontend.orders.status') }}:</strong> <span data-order-status>{{ $order->status_text }}</span></div>
                <div class="col-md-4"><strong>{{ __('frontend.orders.payment_method') }}:</strong> {{ $order->payment_method_text ?? __('frontend.orders.payment_cash') }}</div>
                <div class="col-md-4"><strong>{{ __('frontend.orders.receiver') }}:</strong> {{ $order->shipping_name }}</div>
                <div class="col-md-4"><strong>{{ __('frontend.checkout.phone') }}:</strong> {{ $order->shipping_phone }}</div>
                <div class="col-12"><strong>{{ __('frontend.orders.address') }}:</strong> {{ $order->shipping_address }}</div>
                @if ($order->note)
                    <div class="col-12"><strong>{{ __('frontend.orders.note') }}:</strong> {{ $order->note }}</div>
                @endif
            </div>

            <div class="table-responsive bg-white rounded shadow-sm p-3">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('frontend.orders.product') }}</th>
                            <th>{{ __('frontend.orders.unit_price') }}</th>
                            <th>{{ __('frontend.orders.quantity') }}</th>
                            <th>{{ __('frontend.orders.line_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product?->name ?? '-' }}</td>
                                <td>{{ number_format($item->unit_price_cents, 0, ',', '.') }}đ</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->total_cents, 0, ',', '.') }}đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <p><strong>{{ __('frontend.orders.subtotal') }}:</strong> {{ number_format($order->subtotal_cents, 0, ',', '.') }}đ</p>
                <p><strong>{{ __('frontend.orders.discount') }}:</strong> -{{ number_format($order->total_discount_cents, 0, ',', '.') }}đ</p>
                <p><strong>{{ __('frontend.orders.vat') }}:</strong> {{ number_format($order->vat_cents, 0, ',', '.') }}đ</p>
                <p><strong>{{ __('frontend.orders.shipping') }}:</strong> {{ number_format($order->shipping_fee_cents, 0, ',', '.') }}đ</p>
                <h5><strong>{{ __('frontend.orders.total') }}:</strong> {{ number_format($order->total_amount_cents, 0, ',', '.') }}đ</h5>
            </div>
        </div>
    </section>
@endsection