{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@push('styles')
    <style>
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
            animation: tblRise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #0F172A;
        }

        .header-actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            text-decoration: none;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-edit {
            color: #1D4ED8;
            background: rgba(37, 99, 235, 0.1);
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.35);
        }

        .btn-edit:hover {
            background: rgba(37, 99, 235, 0.18);
            box-shadow: inset 0 0 0 1px var(--nav-secondary), 0 0 18px rgba(37, 99, 235, 0.3);
        }

        .btn-back {
            color: var(--nav-text);
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1px #E2E8F0;
        }

        .btn-back:hover {
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1px #E2E8F0;
        }

        .alert-success {
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            color: #047857;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 12px;
            animation: tblRise 0.5s both;
        }

        .card {
            padding: 26px;
            margin-bottom: 22px;
            background: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.09), inset 0 0 0 1px #E2E8F0;
            animation: tblRise 0.7s 0.1s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .card h2 {
            margin-bottom: 14px;
            font-size: 16px;
            color: #1E293B;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .detail .label {
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--nav-secondary);
        }

        .detail .value {
            font-size: 15px;
            color: #1E293B;
        }

        .detail .sub {
            margin-top: 3px;
            font-size: 13px;
            color: var(--nav-muted);
        }

        .card-review-action {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #E2E8F0;
        }

        .btn-review {
            color: #fff;
            background: #2563EB;
            box-shadow: 0 8px 24px rgba(25, 38, 67, 0.22);
            display: table;
            margin: 16px 0 0 auto;
        }

        .btn-review:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(23, 74, 183, 0.22);
            background: #1D4ED8;
        }

        .detail .btn-review {
            margin-top: 12px;
            display: inline-block;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            color: #1E293B;
            background: rgba(37, 99, 235, 0.18);
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.4);
            border-radius: 999px;
            text-decoration: none;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 999px;
            white-space: nowrap;
        }

        .badge.pending {
            color: #B45309;
            background: rgba(245, 158, 11, 0.14);
            box-shadow: inset 0 0 0 1px rgba(245, 158, 11, 0.35);
        }

        .badge.processing {
            color: #0369A1;
            background: rgba(37, 99, 235, 0.12);
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.35);
        }

        .badge.shipped {
            color: #1D4ED8;
            background: rgba(37, 99, 235, 0.18);
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.4);
        }

        .badge.delivered {
            color: #047857;
            background: rgba(16, 185, 129, 0.14);
            box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.35);
        }

        .badge.cancelled {
            color: #E11D48;
            background: rgba(244, 63, 94, 0.12);
            box-shadow: inset 0 0 0 1px rgba(244, 63, 94, 0.35);
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 12px 14px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-align: left;
            text-transform: uppercase;
            color: var(--nav-secondary);
            border-bottom: 1px solid #E2E8F0;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            font-size: 14px;
            color: var(--nav-text);
            border-bottom: 1px solid #E2E8F0;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .cell-name {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .thumb,
        .thumb-empty {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            object-fit: cover;
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1px #E2E8F0;
        }

        .thumb-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .name {
            font-weight: 600;
            color: #1E293B;
            text-decoration: none;
        }

        a.name:hover {
            color: var(--nav-secondary);
        }

        .price {
            font-weight: 700;
            color: #1E293B;
            white-space: nowrap;
        }

        .totals {
            max-width: 320px;
            margin: 18px 0 0 auto;
        }

        .totals .line {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            color: var(--nav-text);
        }

        .totals .discount {
            color: #047857;
        }

        .totals .grand {
            margin-top: 6px;
            padding-top: 14px;
            font-size: 18px;
            font-weight: 800;
            color: #1E293B;
            border-top: 1px solid #E2E8F0;
        }

        @keyframes tblRise {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @media (max-width: 600px) {
            .page-header h1 {
                font-size: 22px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Order Details</h1>

        <div class="header-actions">
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-edit">Edit</a>
            <a href="{{ route('orders.index') }}" class="btn btn-back">← Back</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="detail-grid">
            <div class="detail">
                <div class="label">Customer</div>
                <div class="value">{{ $order->user->name }}</div>
                <div class="sub">{{ $order->user->email }}</div>
            </div>

            <div class="detail">
                <div class="label">Status</div>
                <div class="value">
                    <span class="badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>
            </div>

            <div class="detail">
                <div class="label">Placed on</div>
                <div class="value">{{ $order->created_at->format('Y-m-d H:i') }}</div>
                <div class="sub">{{ $order->created_at->diffForHumans() }}</div>
            </div>

            <div class="detail">
                <div class="label">Delivery address</div>
                @if ($order->address)
                    <div class="value">{{ $order->address->street }}, {{ $order->address->building_number }}</div>
                    <div class="sub">{{ $order->address->city }}</div>
                @else
                    <div class="value">-</div>
                @endif
            </div>

        </div>
        <a href="{{ route('orders.reviews.create', $order) }}" class="btn btn-review">Add Review</a>
    </div>

    <div class="card">
        <h2>Products</h2>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Line total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($order->products as $product)
                        <tr>
                            <td>
                                <div class="cell-name">
                                    @if ($thumb = $product->getFirstMediaUrl('thumbnail'))
                                        <img src="{{ $thumb }}" alt="{{ $product->name }}" class="thumb">
                                    @else
                                        <div class="thumb-empty">📦</div>
                                    @endif

                                    <a href="{{ route('products.show', $product) }}"
                                        class="name">{{ $product->name }}</a>
                                </div>
                            </td>
                            <td>${{ number_format($product->price_now, 2) }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td class="price">${{ number_format($product->price_now * $product->pivot->quantity, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="totals">
            <div class="line">
                <span>Subtotal</span>
                <span>${{ number_format($order->subtotal, 2) }}</span>
            </div>

            @if ($order->discount_amount > 0)
                <div class="line discount">
                    <span>Discount @if ($order->coupon_code)
                            ({{ $order->coupon_code }})
                        @endif
                    </span>
                    <span>-${{ number_format($order->discount_amount, 2) }}</span>
                </div>
            @endif

            <div class="line grand">
                <span>Total</span>
                <span>${{ number_format($order->total, 2) }}</span>
            </div>
        </div>
    </div>
@endsection
