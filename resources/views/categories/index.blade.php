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
            margin-bottom: 22px;
            animation: tblRise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.4px;
            background: linear-gradient(90deg, #fff, var(--nav-secondary), var(--nav-accent), #fff);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: navShine 6s linear infinite;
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
            background: linear-gradient(90deg, var(--nav-primary), var(--nav-secondary), var(--nav-accent), var(--nav-primary));
            background-size: 300% 100%;
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(124, 92, 255, 0.4);
            cursor: pointer;
            animation: navFlow 6s linear infinite;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 212, 255, 0.4);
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

        .btn-show,
        .btn-edit,
        .btn-delete {
            animation: none;
            background-size: auto;
        }

        .btn-show {
            color: #6ee7b7;
            background: rgba(16, 185, 129, 0.12);
            box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.35);
        }

        .btn-show:hover {
            background: rgba(16, 185, 129, 0.2);
            box-shadow: inset 0 0 0 1px #34d399, 0 0 18px rgba(16, 185, 129, 0.3);
        }

        .btn-edit {
            color: #67e8f9;
            background: rgba(0, 212, 255, 0.1);
            box-shadow: inset 0 0 0 1px rgba(0, 212, 255, 0.35);
        }

        .btn-edit:hover {
            background: rgba(0, 212, 255, 0.18);
            box-shadow: inset 0 0 0 1px var(--nav-secondary), 0 0 18px rgba(0, 212, 255, 0.3);
        }

        .btn-delete {
            color: #ff9fb0;
            background: rgba(255, 92, 122, 0.12);
            box-shadow: inset 0 0 0 1px rgba(255, 92, 122, 0.35);
        }

        .btn-delete:hover {
            background: rgba(255, 92, 122, 0.2);
            box-shadow: inset 0 0 0 1px #ff5c7a, 0 0 18px rgba(255, 92, 122, 0.3);
        }

        /* ---------- Alerts ---------- */
        .alert-success,
        .alert-error {
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            border-radius: 12px;
            animation: tblRise 0.5s both;
        }

        .alert-success {
            color: #86efac;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .alert-error {
            color: #ffb3c0;
            background: rgba(255, 92, 122, 0.1);
            border: 1px solid rgba(255, 92, 122, 0.3);
        }

        /* ---------- Table ---------- */
        .table-wrap {
            overflow-x: auto;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            border-radius: 20px;
            box-shadow:
                0 12px 40px rgba(0, 0, 0, 0.35),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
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
            background: rgba(255, 255, 255, 0.04);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            white-space: nowrap;
        }

        td {
            padding: 16px 18px;
            font-size: 14px;
            color: var(--nav-text);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: rgba(0, 212, 255, 0.06);
        }

        .name {
            font-weight: 600;
            color: #fff;
        }

        .desc {
            color: var(--nav-muted);
            max-width: 320px;
        }

        .tag {
            display: inline-block;
            margin: 2px 4px 2px 0;
            padding: 3px 11px;
            font-size: 12px;
            font-weight: 700;
            color: #c4b5fd;
            background: rgba(124, 92, 255, 0.18);
            box-shadow: inset 0 0 0 1px rgba(124, 92, 255, 0.4);
            border-radius: 999px;
        }

        .cell-name {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cell-name .thumb,
        .cell-name .thumb-empty {
            flex-shrink: 0;
        }

        .thumb,
        .thumb-empty {
            width: 44px;
            height: 44px;
            border-radius: 12px;
        }

        .no-products {
            font-size: 13px;
            color: var(--nav-muted);
            opacity: 0.8;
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
                        <td>
                            <div class="cell-name">
                                @if ($category->cover_url)
                                    <img src="{{ $category->cover_url }}" alt="{{ $category->name }}" class="thumb">
                                @else
                                    <div class="thumb-empty">🗂️</div>
                                @endif

                                <span class="name">{{ $category->name }}</span>
                            </div>
                        </td>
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
