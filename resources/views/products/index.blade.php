{{-- resources/views/products/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Products')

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

        .btn:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 13px;
            border-radius: 10px;
        }

        /* أزرار الإجراءات: شفافة بلون خاص بكل وحدة */
        .btn-show,
        .btn-edit,
        .btn-delete {
            animation: none;
            box-shadow: none;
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

        /* ---------- Alert ---------- */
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

        /* ---------- Table ---------- */
        .table-wrap {
            overflow-x: auto;
            background: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.09),
                inset 0 0 0 1px #E2E8F0;
            animation: tblRise 0.7s 0.1s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 15px 18px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-align: left;
            text-transform: uppercase;
            color: var(--nav-secondary);
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
            white-space: nowrap;
        }

        td {
            padding: 14px 18px;
            font-size: 14px;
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

        .thumb {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 12px;
            background: #F8FAFC;
            box-shadow: 0 0 0 1px #E2E8F0;
        }

        .thumb-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            font-size: 22px;
            background: #F8FAFC;
            border-radius: 12px;
            box-shadow: 0 0 0 1px #E2E8F0;
        }

        .name {
            font-weight: 600;
            color: #1E293B;
        }

        .desc {
            margin-top: 3px;
            font-size: 12px;
            color: var(--nav-muted);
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
            white-space: nowrap;
        }

        .price {
            font-weight: 800;
            color: #1E293B;
            white-space: nowrap;
        }

        .stock {
            display: inline-block;
            padding: 3px 11px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 999px;
        }

        .stock.in {
            color: #047857;
            background: rgba(16, 185, 129, 0.14);
            box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.35);
        }

        .stock.low {
            color: #B45309;
            background: rgba(245, 158, 11, 0.14);
            box-shadow: inset 0 0 0 1px rgba(245, 158, 11, 0.35);
        }

        .stock.out {
            color: #E11D48;
            background: rgba(244, 63, 94, 0.14);
            box-shadow: inset 0 0 0 1px rgba(244, 63, 94, 0.35);
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            color: var(--nav-muted);
            padding: 44px 0;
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

        .pagination-wrap a,
        .pagination-wrap span[aria-current]>span,
        .pagination-wrap span[aria-disabled]>span {
            color: var(--nav-text);
        }

        .pagination-wrap a {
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
        <h1>Products</h1>
        <a href="{{ route('products.create') }}" class="btn">+ Add Product</a>
    </div>
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            @php $thumb = $product->getFirstMediaUrl('thumbnail'); @endphp

                            @if ($thumb)
                                <img src="{{ $thumb }}" alt="{{ $product->name }}" class="thumb">
                            @else
                                <div class="thumb-empty">📦</div>
                            @endif
                            <div class="name">{{ $product->name }}</div>
                            <div class="desc">{{ Str::limit($product->description, 50) }}</div>
                        </td>

                        <td>
                            @if ($product->category)
                                <span class="tag">{{ $product->category->name }}</span>
                            @else
                                <span class="desc">-</span>
                            @endif
                        </td>


                        <td>
                            <span
                                class="stock {{ $product->quantity == 0 ? 'out' : ($product->quantity <= 5 ? 'low' : 'in') }}">
                                {{ $product->quantity }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-show">Show</a>

                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-edit">Edit</a>

                                <form action="{{ route('products.destroy', $product) }}" method="post"
                                    onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-delete"
                                        data-delete-url="{{ route('products.destroy', $product) }}"
                                        data-delete-name="{{ $product->name }}">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">No products yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <x-pagination :paginator="$products" />
    </div>
@endsection
