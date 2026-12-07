@extends('layouts.admin')

@section('title', 'Orders')

@push('styles')
    <style>
        .orders-page .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .orders-page .page-head h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .orders-page .page-head p {
            margin: 2px 0 0;
            color: #6c757d;
            font-size: .9rem;
        }

        /* status tabs */
        .status-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .status-tabs a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: .83rem;
            font-weight: 600;
            color: #495057;
            background: #fff;
            border: 1px solid #e3e6ea;
            text-decoration: none;
            transition: background .15s, border-color .15s, color .15s, transform .15s;
        }

        .status-tabs a:hover {
            background: #f4f6f8;
            transform: translateY(-1px);
        }

        .status-tabs a.active {
            background: #212529;
            border-color: #212529;
            color: #fff;
        }

        .status-tabs .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #adb5bd;
        }

        .status-tabs .dot.pending {
            background: #f5a623;
        }

        .status-tabs .dot.processing {
            background: #0dcaf0;
        }

        .status-tabs .dot.shipped {
            background: #0d6efd;
        }

        .status-tabs .dot.delivered {
            background: #198754;
        }

        .status-tabs .dot.cancelled {
            background: #dc3545;
        }

        /* filter bar */
        .filter-card {
            border: 1px solid #e9ecef;
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap svg {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #868e96;
            pointer-events: none;
        }

        .search-wrap .form-control {
            padding-left: 38px;
        }

        .filter-card .form-control,
        .filter-card .form-select {
            border-radius: 10px;
            font-size: .9rem;
        }

        /* table */
        .orders-card {
            border: 1px solid #e9ecef;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
        }

        .orders-table thead th {
            background: #f8f9fa;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #6c757d;
            border-bottom: 1px solid #e9ecef;
            padding: 13px 16px;
            white-space: nowrap;
        }

        .orders-table tbody td {
            padding: 14px 16px;
            border-color: #f1f3f5;
            vertical-align: middle;
        }

        .orders-table tbody tr {
            transition: background .15s;
        }

        .orders-table tbody tr:hover {
            background: #fafbfc;
        }

        .order-no {
            font-weight: 700;
            color: #212529;
            text-decoration: none;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: .86rem;
        }

        .order-no:hover {
            color: #0d6efd;
            text-decoration: underline;
        }

        .cust {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            background: linear-gradient(135deg, #6c8cff, #4a63d8);
        }

        .avatar.guest {
            background: linear-gradient(135deg, #adb5bd, #868e96);
        }

        .cust .name {
            font-weight: 600;
            font-size: .9rem;
            line-height: 1.2;
        }

        .cust .mail {
            font-size: .76rem;
            color: #868e96;
        }

        .amount {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 30px;
            font-size: .74rem;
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

        .date-main {
            font-size: .88rem;
            font-weight: 500;
        }

        .date-sub {
            font-size: .75rem;
            color: #868e96;
        }

        .row-actions {
            display: inline-flex;
            gap: 6px;
        }

        .icon-act {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1px solid #e3e6ea;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #495057;
            cursor: pointer;
            transition: background .15s, color .15s, border-color .15s, transform .15s;
        }

        .icon-act svg {
            width: 16px;
            height: 16px;
        }

        .icon-act:hover {
            transform: translateY(-1px);
        }

        .icon-act.view:hover {
            background: #f1f3f5;
        }

        .icon-act.edit:hover {
            background: #e3edff;
            color: #0b5ed7;
            border-color: #b6d0ff;
        }

        .icon-act.del:hover {
            background: #fde8ea;
            color: #b02a37;
            border-color: #f5b5bb;
        }

        .empty-orders {
            padding: 60px 20px;
            text-align: center;
            color: #6c757d;
        }

        .empty-orders .ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: #f1f3f5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-orders .ico svg {
            width: 28px;
            height: 28px;
            color: #adb5bd;
        }

        .empty-orders h5 {
            color: #212529;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .table-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 18px;
            background: #fff;
            border-top: 1px solid #e9ecef;
        }

        .table-foot .info {
            font-size: .82rem;
            color: #6c757d;
        }

        .table-foot .pagination {
            margin: 0;
        }

        @media (max-width: 768px) {
            .hide-sm {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $currency = setting('currency', '$');
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $hasFilters = request()->filled('search') || request()->filled('status') || request()->filled('payment_status');
        $keep = request()->only(['search', 'payment_status']);
    @endphp

    <div class="orders-page">

        <div class="page-head">
            <div>
                <h1>Orders</h1>
                <p>
                    {{ number_format($orders->total()) }} {{ \Illuminate\Support\Str::plural('order', $orders->total()) }}
                    @if ($hasFilters)
                        matching your filters
                    @endif
                </p>
            </div>
        </div>

        {{-- Status quick tabs --}}
        <div class="status-tabs">
            <a href="{{ route('admin.orders.index', array_filter(request()->except(['status', 'page']))) }}"
                class="{{ request('status') ? '' : 'active' }}">All</a>
            @foreach ($statuses as $s)
                <a href="{{ route('admin.orders.index', array_merge(request()->except('page'), ['status' => $s])) }}"
                    class="{{ request('status') === $s ? 'active' : '' }}">
                    <span class="dot {{ $s }}"></span>{{ ucfirst($s) }}
                </a>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="card filter-card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-center">
                    <div class="col-12 col-md">
                        <div class="search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M21 21l-4.3-4.3" />
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Search by order number…">
                        </div>
                    </div>
                    <div class="col-6 col-md-auto">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-auto">
                        <select name="payment_status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Payments</option>
                            @foreach (['unpaid', 'paid', 'refunded'] as $status)
                                <option value="{{ $status }}" @selected(request('payment_status') === $status)>{{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button class="btn btn-dark px-4" type="submit" style="border-radius:10px">Filter</button>
                        @if ($hasFilters)
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary"
                                style="border-radius:10px">Clear</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="card orders-card">
            <div class="table-responsive">
                <table class="table orders-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th class="hide-sm">Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            @php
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
                                $custName = $order->user?->name;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        class="order-no">{{ $order->order_number }}</a>
                                </td>
                                <td>
                                    <div class="cust">
                                        <div class="avatar {{ $custName ? '' : 'guest' }}">
                                            {{ $custName ? mb_substr($custName, 0, 1) : 'G' }}</div>
                                        <div>
                                            <div class="name">{{ $custName ?? 'Guest' }}</div>
                                            @if ($order->user?->email)
                                                <div class="mail">{{ $order->user->email }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="amount">{{ $currency }}{{ number_format($order->total, 2) }}</td>
                                <td><span class="pill pill-{{ $statusColor }}">{{ ucfirst($order->status) }}</span></td>
                                <td><span
                                        class="pill pill-{{ $payColor }}">{{ ucfirst($order->payment_status) }}</span>
                                </td>
                                <td class="hide-sm">
                                    <div class="date-main">{{ $order->created_at->format('M d, Y') }}</div>
                                    <div class="date-sub">{{ $order->created_at->format('h:i A') }} ·
                                        {{ $order->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="text-end">
                                    <div class="row-actions">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="icon-act view"
                                            title="View" aria-label="View order {{ $order->order_number }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.orders.edit', $order) }}" class="icon-act edit"
                                            title="Edit" aria-label="Edit order {{ $order->order_number }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Delete order {{ $order->order_number }}? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-act del" title="Delete"
                                                aria-label="Delete order {{ $order->order_number }}">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18" />
                                                    <path d="M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2" />
                                                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-0">
                                    <div class="empty-orders">
                                        <div class="ico">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 8l-9-5-9 5v8l9 5 9-5V8z" />
                                                <path d="M3 8l9 5 9-5M12 13v8" />
                                            </svg>
                                        </div>
                                        <h5>No orders found</h5>
                                        <p class="mb-3">
                                            {{ $hasFilters ? 'Try changing or clearing your filters.' : 'Orders will appear here once customers start buying.' }}
                                        </p>
                                        @if ($hasFilters)
                                            <a href="{{ route('admin.orders.index') }}"
                                                class="btn btn-sm btn-outline-secondary" style="border-radius:10px">Clear
                                                filters</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->count())
                <div class="table-foot">
                    <div class="info">Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of
                        {{ number_format($orders->total()) }}</div>
                    @if ($orders->hasPages())
                        {{ $orders->withQueryString()->links() }}
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
