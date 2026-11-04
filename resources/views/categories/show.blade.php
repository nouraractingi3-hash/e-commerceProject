{{-- resources/views/categories/show.blade.php --}}
@extends('layouts.app')

@section('title', $category->name)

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

        .header-actions {
            display: flex;
            gap: 8px;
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

        .btn-back {
            color: #374151;
            background: #e5e7eb;
        }

        .card {
            padding: 26px;
            margin-bottom: 22px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        .card h2 {
            font-size: 18px;
            margin-bottom: 14px;
        }

        .detail {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .detail:last-child {
            border-bottom: none;
        }

        .detail .label {
            width: 130px;
            flex-shrink: 0;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
        }

        .detail .value {
            font-size: 14px;
            color: #1f2937;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 12px 14px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-align: left;
            text-transform: uppercase;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 14px;
            font-size: 14px;
            border-bottom: 1px solid #f0f1f3;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .empty {
            text-align: center;
            color: #9ca3af;
            padding: 30px 0;
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>{{ $category->name }}</h1>

        <div class="header-actions">
            <a href="{{ route('categories.edit', $category) }}" class="btn">Edit</a>
            <a href="{{ route('categories.index') }}" class="btn btn-back">Back</a>
        </div>
    </div>

    <div class="card">
        <h2>Details</h2>
        <div class="detail">
            <div class="label">Name</div>
            <div class="value">{{ $category->name }}</div>
        </div>
        <div class="detail">
            <div class="label">Description</div>
            <div class="value">{{ $category->description }}</div>
        </div>
    </div>

    <div class="card">
        <h2>Products ({{ $category->products->count() }})</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($category->products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty">No products in this category</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
