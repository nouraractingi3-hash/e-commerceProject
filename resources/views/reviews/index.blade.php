{{-- resources/views/reviews/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Reviews')

@push('styles')
    <style>
        .page-header {
            margin-bottom: 22px;
            animation: tblRise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #0F172A;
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
            text-decoration: none;
            transition: color 0.2s;
        }

        a.name:hover {
            color: var(--nav-secondary);
        }

        a.name:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
            border-radius: 4px;
        }

        .muted {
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

        .stars {
            white-space: nowrap;
            font-size: 16px;
            letter-spacing: 1px;
        }

        .stars .on {
            color: #F59E0B;
        }

        .stars .off {
            color: #CBD5E1;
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
        <h1>Reviews</h1>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>
                            @if ($review->product->image_path)
                                <img src="{{ Str::startsWith($review->product->image_path, ['http://', 'https://']) ? $review->product->image_path : asset($review->product->image_path) }}"
                                    alt="{{ $review->product->name }}" class="thumb">
                            @else
                                <div class="thumb-empty">📦</div>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('products.show', $review->product) }}" class="name">
                                {{ $review->product->name }}
                            </a>
                        </td>

                        <td>
                            @if ($review->product->category)
                                <span class="tag">{{ $review->product->category->name }}</span>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>

                        <td>
                            <div class="stars" title="{{ $review->rating }}/5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i <= $review->rating ? 'on' : 'off' }}">★</span>
                                @endfor
                            </div>
                        </td>

                        <td>
                            @if ($review->title)
                                <div class="name">{{ $review->title }}</div>
                            @endif
                            <div class="muted">{{ Str::limit($review->comment, 60) }}</div>
                        </td>

                        <td>{{ $review->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">You haven't reviewed any product yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <x-pagination :paginator="$reviews" />
    </div>
@endsection
