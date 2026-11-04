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
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 8px;
        }

        .btn-show {
            background: #ecfdf5;
            color: #059669;
        }

        .btn-edit {
            background: #eef0ff;
            color: #4f46e5;
        }

        .btn-delete {
            background: #fef2f2;
            color: #dc2626;
        }

        .alert-success {
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            color: #15803d;
            background: #dcfce7;
            border-radius: 10px;
        }

        .table-wrap {
            overflow-x: auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 14px 18px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-align: left;
            text-transform: uppercase;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        td {
            padding: 14px 18px;
            font-size: 14px;
            border-bottom: 1px solid #f0f1f3;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fafafe;
        }

        .thumb {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 10px;
            background: #f3f4f6;
        }

        .thumb-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            font-size: 22px;
            background: #f3f4f6;
            border-radius: 10px;
        }

        .name {
            font-weight: 600;
        }

        .desc {
            margin-top: 3px;
            font-size: 12px;
            color: #6b7280;
        }

        .tag {
            display: inline-block;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #4f46e5;
            background: #eef0ff;
            border-radius: 999px;
            white-space: nowrap;
        }

        .price {
            font-weight: 700;
            white-space: nowrap;
        }

        .stock {
            display: inline-block;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 999px;
        }

        .stock.in {
            background: #dcfce7;
            color: #15803d;
        }

        .stock.low {
            background: #fef3c7;
            color: #b45309;
        }

        .stock.out {
            background: #fee2e2;
            color: #b91c1c;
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
            color: #9ca3af;
            padding: 40px 0;
        }

        .pagination-wrap {
            margin-top: 20px;
        }

        .pagination-wrap svg {
            width: 18px;
            height: 18px;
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
                    <th>Image</th>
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
                            @if ($product->image_path)
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="thumb">
                            @else
                                <div class="thumb-empty">📦</div>
                            @endif
                        </td>

                        <td>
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
