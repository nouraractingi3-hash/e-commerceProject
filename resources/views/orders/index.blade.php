{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')

@section('title', 'All Orders')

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

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            color: #fff;
            text-decoration: none;
            background: #2563EB;
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.22);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.22);
            background: #1D4ED8;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 13px;
            border-radius: 10px;
        }

        .btn-show,
        .btn-edit,
        .btn-delete {
            animation: none;
            background-size: auto;
        }

        .btn-show {
            color: #047857;
            background: rgba(16, 185, 129, 0.12);
            box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.35);
        }

        .btn-show:hover {
            background: rgba(16, 185, 129, 0.2);
            box-shadow: inset 0 0 0 1px #10B981, 0 0 18px rgba(16, 185, 129, 0.3);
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

        .btn-delete {
            color: #E11D48;
            background: rgba(244, 63, 94, 0.12);
            box-shadow: inset 0 0 0 1px rgba(244, 63, 94, 0.35);
        }

        .btn-delete:hover {
            background: rgba(244, 63, 94, 0.2);
            box-shadow: inset 0 0 0 1px #F43F5E, 0 0 18px rgba(244, 63, 94, 0.3);
        }

        /* ---------- Alerts ---------- */
        .alert-success {
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            border-radius: 12px;
            color: #047857;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            animation: tblRise 0.5s both;
        }

        /* ---------- Table ---------- */
        .table-wrap {
            overflow: hidden;
            /* بدل overflow-x: auto */
            background: #F8FAFC;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.09), inset 0 0 0 1px #E2E8F0;
            animation: tblRise 0.7s 0.1s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 12px 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-align: left;
            text-transform: uppercase;
            color: var(--nav-secondary);
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }

        td {
            padding: 12px 10px;
            font-size: 13px;
            color: var(--nav-text);
            border-bottom: 1px solid #E2E8F0;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: rgba(37, 99, 235, 0.06);
        }

        .name {
            font-weight: 600;
            color: #1E293B;
        }

        .desc {
            color: var(--nav-muted);
        }

        .price {
            font-weight: 700;
            color: #1E293B;
            white-space: nowrap;
        }

        .tag {
            display: inline-block;
            padding: 3px 11px;
            font-size: 12px;
            font-weight: 700;
            color: #0369A1;
            background: rgba(14, 165, 233, 0.12);
            box-shadow: inset 0 0 0 1px rgba(14, 165, 233, 0.35);
            border-radius: 999px;
        }

        .no-products {
            font-size: 13px;
            color: var(--nav-muted);
            opacity: 0.8;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: nowrap;
        }

        .actions .btn {
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: var(--nav-muted);
            padding: 44px 0;
        }

        /* ---------- Status badges ---------- */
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

        .product-list {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .tag.more {
            color: var(--nav-muted);
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1px #E2E8F0;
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

        /* ---------- Pagination ---------- */
        .pagination-wrap {
            margin-top: 22px;
            color: var(--nav-muted);
            font-size: 14px;
        }

        .pagination-wrap svg {
            width: 18px;
            height: 18px;
        }

        .pagination-wrap a {
            color: var(--nav-text);
            transition: color 0.2s;
        }

        .pagination-wrap a:hover {
            color: var(--nav-secondary);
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

        @media (max-width: 480px) {
            .page-header h1 {
            font-size: 22px;
        }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Orders</h1>
        <a href="{{ route('orders.create') }}" class="btn">+ Add Order</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Address</th>
                    {{-- <th>Products</th> --}}
                    <th>Coupon</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="name">{{ $order->user->name }}</td>
                        <td class="desc">{{ $order->address->city ?? '-' }}</td>

                        {{-- <td>
                            @foreach ($order->products as $product)
                                <span class="tag">{{ $product->name }}</span>
                            @endforeach
                        </td> --}}
                        <td>
                            @if ($order->coupon_code)
                                <span class="tag">{{ $order->coupon_code }}</span>
                            @else
                                <span class="no-products">-</span>
                            @endif
                        </td>
                        <td>${{ number_format($order->subtotal, 2) }}</td>
                        <td>${{ number_format($order->discount_amount, 2) }}</td>
                        <td class="price">${{ number_format($order->total, 2) }}</td>
                        <td>
                            <span class="badge {{ $order->status->value ?? $order->status }}">
                                {{ ucfirst($order->status->value ?? $order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-show">Show</a>

                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-edit">Edit</a>

                                <button type="button" class="btn btn-sm btn-delete"
                                    data-delete-url="{{ route('orders.destroy', $order) }}"
                                    data-delete-name="Order #{{ $order->id }}">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="empty">No orders found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <x-pagination :paginator="$orders" />
    </div>
@endsection
