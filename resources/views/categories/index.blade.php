{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Categories')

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

        .alert-error {
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            color: #b91c1c;
            background: #fee2e2;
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
        }

        td {
            padding: 16px 18px;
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

        .name {
            font-weight: 600;
        }

        .desc {
            color: #6b7280;
            max-width: 320px;
        }

        .tag {
            display: inline-block;
            margin: 2px 4px 2px 0;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #4f46e5;
            background: #eef0ff;
            border-radius: 999px;
        }

        .no-products {
            font-size: 13px;
            color: #9ca3af;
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

        .btn-show {
            background: #ecfdf5;
            color: #059669;
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Categories</h1>
        <a href="{{ route('categories.create') }}" class="btn">+ Add Category</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @error('category')
        <div class="alert-error">{{ $message }}</div>
    @enderror

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="name">{{ $category->name }}</td>
                        <td class="desc">{{ Str::limit($category->description, 60) }}</td>
                        <td>
                            @forelse ($category->products as $product)
                                <span class="tag">{{ $product->name }}</span>
                            @empty
                                <span class="no-products">No products</span>
                            @endforelse
                        </td>
                        <td>{{ $category->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-show">Show</a>

                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-edit">Edit</a>

                                <form action="{{ route('categories.destroy', $category) }}" method="post"
                                    onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-delete"
                                        data-delete-url="{{ route('categories.destroy', $category) }}"
                                        data-delete-name="{{ $category->name }}">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">No categories yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <x-pagination :paginator="$categories" />
    </div>
@endsection
