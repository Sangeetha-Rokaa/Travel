@extends('layouts.admin')

@section('title', $order->order_number)

@push('styles')
    <style>
        .order-show .crumbs {
            font-size: .8rem;
            color: #868e96;
            margin-bottom: 6px;
        }

        .order-show .crumbs a {
            color: #868e96;
            text-decoration: none;
        }

        .order-show .crumbs a:hover {
            color: #212529;
            text-decoration: underline;
        }

        .order-show .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }

        .order-show .page-head h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .order-show .page-head .sub {
            color: #6c757d;
            font-size: .86rem;
            margin-top: 4px;
        }

        .order-show .head-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .order-show .head-actions .btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: .85rem;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .order-show .head-actions svg {
            width: 15px;
            height: 15px;
        }

        .o-card {
            border: 1px solid #e9ecef;
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
            background: #fff;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .o-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 20px;
            border-bottom: 1px solid #f1f3f5;
        }

        .o-card-head h2 {
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .o-card-head h2 svg {
            width: 17px;
            height: 17px;
            color: #868e96;
        }

        .o-card-head .count {
            font-size: .76rem;
            color: #6c757d;
            font-weight: 600;
            background: #f1f3f5;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .o-card-body {
            padding: 20px;
        }

        /* pills (shared look with orders list) */
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .pill-warning {
            background: #fff4de;
            color: #b26a00;
        }

        .pill-info {
            background: #e0f7fc;
            color: #0a7c91;
        }

        .pill-primary {
            background: #e3edff;
            color: #0b5ed7;
        }

        .pill-success {
            background: #e1f5ea;
            color: #137a46;
        }

        .pill-danger {
            background: #fde8ea;
            color: #b02a37;
        }

        .pill-secondary {
            background: #eceef1;
            color: #5c636a;
        }

        /* progress tracker */
        .tracker {
            display: flex;
            align-items: flex-start;
            padding: 26px 20px 22px;
        }

        .tracker .t-step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .tracker .t-step::before {
            content: '';
            position: absolute;
            top: 15px;
            left: -50%;
            width: 100%;
            height: 3px;
            background: #e9ecef;
            z-index: 0;
            border-radius: 3px;
        }

        .tracker .t-step:first-child::before {
            display: none;
        }

        .tracker .t-step.done::before,
        .tracker .t-step.current::before {
            background: #198754;
        }

        .tracker .t-dot {
            position: relative;
            z-index: 1;
            width: 32px;
            height: 32px;
            margin: 0 auto 9px;
            border-radius: 50%;
            background: #fff;
            border: 3px solid #dee2e6;
            color: #adb5bd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .72rem;
            font-weight: 700;
        }

        .tracker .t-dot svg {
            width: 14px;
            height: 14px;
        }

        .tracker .t-step.done .t-dot {
            background: #198754;
            border-color: #198754;
            color: #fff;
        }

        .tracker .t-step.current .t-dot {
            border-color: #198754;
            color: #198754;
            box-shadow: 0 0 0 5px rgba(25, 135, 84, .15);
        }

        .tracker .t-label {
            font-size: .78rem;
            font-weight: 600;
            color: #868e96;
        }

        .tracker .t-step.done .t-label,
        .tracker .t-step.current .t-label {
            color: #212529;
        }

        .cancel-banner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            background: #fde8ea;
            color: #b02a37;
            font-weight: 600;
            font-size: .9rem;
        }

        .cancel-banner svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* info list */
        .info-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin: 0;
        }

        .info-list .row-i {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: .88rem;
        }

        .info-list dt {
            color: #6c757d;
            font-weight: 500;
        }

        .info-list dd {
            margin: 0;
            font-weight: 600;
            text-align: right;
        }

        .cust-line {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            background: linear-gradient(135deg, #6c8cff, #4a63d8);
        }

        .avatar.guest {
            background: linear-gradient(135deg, #adb5bd, #868e96);
        }

        .cust-line .n {
            font-weight: 700;
            line-height: 1.2;
        }

        .cust-line .m {
            font-size: .8rem;
            color: #868e96;
        }

        .addr {
            white-space: pre-line;
            font-size: .9rem;
            line-height: 1.6;
            margin: 0;
            color: #343a40;
        }

        .addr.empty {
            color: #adb5bd;
        }

        /* items table */
        .items-table thead th {
            background: #f8f9fa;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #6c757d;
            border-bottom: 1px solid #e9ecef;
            padding: 12px 20px;
        }

        .items-table tbody td {
            padding: 16px 20px;
            border-color: #f1f3f5;
            vertical-align: middle;
        }

        .items-table .p-name {
            font-weight: 600;
        }

        .items-table .num {
            font-variant-numeric: tabular-nums;
        }

        .qty-chip {
            display: inline-block;
            min-width: 30px;
            text-align: center;
            background: #f1f3f5;
            border-radius: 8px;
            padding: 3px 9px;
            font-weight: 700;
            font-size: .83rem;
        }

        .totals {
            padding: 18px 20px 20px;
            background: #fafbfc;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: flex-end;
        }

        .totals .box {
            width: 100%;
            max-width: 330px;
        }

        .totals .t-row {
            display: flex;
            justify-content: space-between;
            font-size: .9rem;
            color: #6c757d;
            padding: 6px 0;
            font-variant-numeric: tabular-nums;
        }

        .totals .t-row span:last-child {
            color: #212529;
            font-weight: 500;
        }

        .totals .t-grand {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
            padding-top: 14px;
            border-top: 2px solid #212529;
        }

        .totals .t-grand span:first-child {
            font-weight: 700;
        }

        .totals .t-grand span:last-child {
            font-size: 1.35rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .notes-body {
            background: #fffbea;
            border-left: 4px solid #f5c542;
            padding: 14px 18px;
            border-radius: 8px;
            font-size: .9rem;
            white-space: pre-line;
        }

        @media (max-width: 576px) {
            .tracker .t-label {
                font-size: .68rem;
            }
        }

        @media print {

            .head-actions,
            .crumbs,
            .sidebar,
            nav.navbar,
            .no-print {
                display: none !important;
            }

            .o-card {
                box-shadow: none;
                break-inside: avoid;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $currency = setting('currency', '$');
        $statusColor = match ($order->status) {
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
        $payColor =
            $order->payment_status === 'paid'
                ? 'success'
                : ($order->payment_status === 'refunded'
                    ? 'secondary'
                    : 'warning');

        $steps = [
            'pending' => 'Placed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
        ];
        $stepKeys = array_keys($steps);
        $currentIndex = array_search($order->status, $stepKeys, true);
        $custName = $order->user?->name;
    @endphp

    <div class="order-show">

        <div class="crumbs">
            <a href="{{ route('admin.orders.index') }}">Orders</a> &nbsp;/&nbsp; {{ $order->order_number }}
        </div>

        <div class="page-head">
            <div>
                <h1>
                    Order {{ $order->order_number }}
                    <span class="pill pill-{{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                    <span class="pill pill-{{ $payColor }}">{{ ucfirst($order->payment_status) }}</span>
                </h1>
                <div class="sub">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}
                    · {{ $order->created_at->diffForHumans() }}</div>
            </div>
            <div class="head-actions">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M15 6l-6 6 6 6" />
                    </svg> Back
                </a>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M6 9V2h12v7" />
                        <path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
                        <path d="M6 14h12v8H6z" />
                    </svg> Print
                </button>
                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-dark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                    </svg> Edit Status
                </a>
            </div>
        </div>

        {{-- Progress --}}
        <div class="o-card">
            @if ($order->status === 'cancelled')
                <div class="cancel-banner">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M15 9l-6 6M9 9l6 6" />
                    </svg>
                    This order was cancelled.
                </div>
            @else
                <div class="tracker">
                    @foreach ($steps as $key => $label)
                        @php
                            $i = array_search($key, $stepKeys, true);
                            $state =
                                $currentIndex === false
                                    ? ''
                                    : ($i < $currentIndex
                                        ? 'done'
                                        : ($i === $currentIndex
                                            ? 'current'
                                            : ''));
                        @endphp
                        <div class="t-step {{ $state }}">
                            <div class="t-dot">
                                @if ($state === 'done')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12l5 5L20 7" />
                                    </svg>
                                @else
                                    {{ $i + 1 }}
                                @endif
                            </div>
                            <div class="t-label">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="row g-4">
            {{-- Left: items (shown first on mobile via order) --}}
            <div class="col-lg-8 order-lg-2">
                <div class="o-card">
                    <div class="o-card-head">
                        <h2>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 8l-9-5-9 5v8l9 5 9-5V8z" />
                                <path d="M3 8l9 5 9-5M12 13v8" />
                            </svg>
                            Items
                        </h2>
                        <span class="count">{{ $order->items->sum('quantity') }}
                            {{ \Illuminate\Support\Str::plural('unit', $order->items->sum('quantity')) }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table items-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="p-name">{{ $item->product_name }}</td>
                                        <td class="text-end num">{{ $currency }}{{ number_format($item->price, 2) }}
                                        </td>
                                        <td class="text-center"><span class="qty-chip">{{ $item->quantity }}</span></td>
                                        <td class="text-end num fw-semibold">
                                            {{ $currency }}{{ number_format($item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="totals">
                        <div class="box">
                            <div class="t-row">
                                <span>Subtotal</span><span>{{ $currency }}{{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="t-row">
                                <span>Tax</span><span>{{ $currency }}{{ number_format($order->tax, 2) }}</span></div>
                            <div class="t-row">
                                <span>Shipping</span><span>{{ $order->shipping_cost > 0 ? $currency . number_format($order->shipping_cost, 2) : 'Free' }}</span>
                            </div>
                            <div class="t-grand">
                                <span>Total</span><span>{{ $currency }}{{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($order->notes)
                    <div class="o-card">
                        <div class="o-card-head">
                            <h2>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9l-6-6z" />
                                    <path d="M14 3v6h6M8 13h8M8 17h5" />
                                </svg>
                                Order Notes
                            </h2>
                        </div>
                        <div class="o-card-body">
                            <div class="notes-body">{{ $order->notes }}</div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right: customer, info, addresses --}}
            <div class="col-lg-4 order-lg-1">
                <div class="o-card">
                    <div class="o-card-head">
                        <h2>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            Customer
                        </h2>
                    </div>
                    <div class="o-card-body">
                        <div class="cust-line">
                            <div class="avatar {{ $custName ? '' : 'guest' }}">
                                {{ $custName ? mb_substr($custName, 0, 1) : 'G' }}</div>
                            <div>
                                <div class="n">{{ $custName ?? 'Guest' }}</div>
                                @if ($order->user?->email)
                                    <div class="m"><a href="mailto:{{ $order->user->email }}"
                                            class="text-decoration-none text-reset">{{ $order->user->email }}</a></div>
                                @else
                                    <div class="m">No account</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="o-card">
                    <div class="o-card-head">
                        <h2>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 6v6l4 2" />
                            </svg>
                            Order Info
                        </h2>
                    </div>
                    <div class="o-card-body">
                        <dl class="info-list">
                            <div class="row-i">
                                <dt>Order #</dt>
                                <dd><code>{{ $order->order_number }}</code></dd>
                            </div>
                            <div class="row-i">
                                <dt>Status</dt>
                                <dd><span class="pill pill-{{ $statusColor }}">{{ ucfirst($order->status) }}</span></dd>
                            </div>
                            <div class="row-i">
                                <dt>Payment</dt>
                                <dd><span
                                        class="pill pill-{{ $payColor }}">{{ ucfirst($order->payment_status) }}</span>
                                </dd>
                            </div>
                            <div class="row-i">
                                <dt>Date</dt>
                                <dd>{{ $order->created_at->format('M d, Y') }}</dd>
                            </div>
                            <div class="row-i">
                                <dt>Time</dt>
                                <dd>{{ $order->created_at->format('h:i A') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="o-card">
                    <div class="o-card-head">
                        <h2>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            Shipping Address
                        </h2>
                    </div>
                    <div class="o-card-body">
                        <p class="addr {{ $order->shipping_address ? '' : 'empty' }}">
                            {{ $order->shipping_address ?: 'Not provided' }}</p>
                    </div>
                </div>

                <div class="o-card">
                    <div class="o-card-head">
                        <h2>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <path d="M2 10h20" />
                            </svg>
                            Billing Address
                        </h2>
                    </div>
                    <div class="o-card-body">
                        <p class="addr {{ $order->billing_address ? '' : 'empty' }}">
                            {{ $order->billing_address ?: 'Not provided' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
