{{-- resources/views/reviews/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Reviews')

@push('styles')
    <style>
        .page-header {
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 24px;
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
            color: inherit;
            text-decoration: none;
        }

        a.name:hover {
            color: #4f46e5;
        }

        .muted {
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

        .stars {
            white-space: nowrap;
            font-size: 16px;
            letter-spacing: 1px;
        }

        .stars .on {
            color: #f59e0b;
        }

        .stars .off {
            color: #d1d5db;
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
