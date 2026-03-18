@extends('layouts.sincay')

@section('title', __('frontend.orders.title'))

@section('content')
    <section class="titles text-center text-white"
        style="background: url({{ asset('assets/images/bgintro.png') }}) center/cover no-repeat; min-height: 320px;">
        <div class="container">
            <h2 class="tit">{{ __('frontend.orders.title') }}</h2>
        </div>
    </section>

    <section class="section-mainmenu p-t-110 p-b-70">
        <div class="container">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('my-orders') }}" method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="{{ __('frontend.orders.search_placeholder') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">{{ __('frontend.orders.all_status') }}</option>
                        @foreach (['pending', 'confirmed', 'preparing', 'delivering', 'completed', 'cancel_requested', 'cancelled'] as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                {{ __('frontend.status.' . $status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4">{{ __('frontend.orders.filter') }}</button>
                    <a href="{{ route('my-orders') }}" class="btn btn-secondary px-4">{{ __('frontend.orders.reset') }}</a>
                </div>
            </form>

            @if ($orders->isEmpty())
                <div class="text-center py-5 bg-white rounded shadow-sm border">
                    <i class="fas fa-box-open fa-4x text-muted mb-3 opacity-50"></i>
                    <h4>{{ __('frontend.orders.empty_title') }}</h4>
                    <p class="text-muted">{{ __('frontend.orders.empty_hint') }}</p>
                    <a href="{{ route('menu') }}" class="btn btn-danger mt-3 px-4 rounded-pill">{{ __('frontend.orders.order_now') }}</a>
                </div>
            @else
                <div class="bg-white rounded shadow-sm p-3 border">
                    <div class="table-responsive table-scrollable-container">
                        <table class="table align-middle table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3">{{ __('frontend.orders.code') }}</th>
                                    <th class="py-3">{{ __('frontend.orders.date') }}</th>
                                    <th class="py-3 text-center">{{ __('frontend.orders.items') }}</th>
                                    <th class="py-3 text-end">{{ __('frontend.orders.total') }}</th>
                                    <th class="py-3">{{ __('frontend.orders.status') }}</th>
                                    <th class="py-3">{{ __('frontend.orders.payment_method') }}</th>
                                    <th class="py-3 text-center">{{ __('frontend.orders.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr data-order-id="{{ $order->id }}">
                                        <td class="fw-bold text-primary">
                                            {{ $order->order_number ?? '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary rounded-pill">{{ $order->items_count }}</span>
                                        </td>
                                        <td class="fw-bold text-danger text-end">
                                            {{ number_format($order->total_amount_cents, 0, ',', '.') }}đ
                                        </td>
                                        <td data-order-status>{{ $order->status_text ?? __('frontend.status.' . $order->status) }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ $order->payment_method_text ?? __('frontend.orders.payment_cash') }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('my-orders.show', $order) }}"
                                                    class="btn btn-sm btn-outline-primary" title="{{ __('frontend.orders.view') }}">
                                                    <i class="fas fa-eye"></i> {{ __('frontend.orders.view') }}
                                                </a>
                                                @if (in_array($order->status, ['pending', 'confirmed'], true))
                                                    <form action="{{ route('my-orders.cancel', $order) }}" method="POST"
                                                        class="d-inline m-0 js-cancel-order-form"
                                                        data-order-id="{{ $order->id }}"
                                                        onsubmit="return confirm('{{ __('frontend.orders.cancel_confirm') }}');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="{{ __('frontend.orders.cancel_request') }}">
                                                            <i class="fas fa-times"></i> {{ __('frontend.orders.cancel_request') }}
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection