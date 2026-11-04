{{-- resources/views/products/show.blade.php --}}
@extends('layouts.app')

@section('title', $product->name)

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

        .product-card {
            display: flex;
            gap: 28px;
            padding: 26px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        .product-image {
            width: 320px;
            flex-shrink: 0;
        }

        .product-image img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 14px;
            background: #f3f4f6;
        }

        .image-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            aspect-ratio: 1 / 1;
            font-size: 64px;
            background: #f3f4f6;
            border-radius: 14px;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .tag {
            display: inline-block;
            padding: 4px 12px;
            margin-bottom: 12px;
            font-size: 12px;
            font-weight: 600;
            color: #4f46e5;
            background: #eef0ff;
            border-radius: 999px;
        }

        .product-info h2 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .price {
            margin-bottom: 18px;
            font-size: 30px;
            font-weight: 700;
            color: #4f46e5;
        }

        .description {
            margin-bottom: 22px;
            font-size: 15px;
            line-height: 1.7;
            color: #4b5563;
        }

        .stock {
            display: inline-block;
            padding: 5px 14px;
            font-size: 13px;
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

        .meta {
            margin-top: 22px;
            padding-top: 16px;
            font-size: 13px;
            color: #9ca3af;
            border-top: 1px solid #f0f1f3;
        }

        .meta span {
            display: block;
            margin-top: 4px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
            width: 100%;
        }

        .card-footer .meta {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .card-footer .btn-review {
            margin-left: auto;
            flex-shrink: 0;
        }

        .my-review {
            display: block;
            margin-top: 22px;
            padding: 24px;
            color: inherit;
            text-decoration: none;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .my-review:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
        }

        .my-review h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .stars {
            font-size: 22px;
            letter-spacing: 2px;
        }

        .stars .on {
            color: #f59e0b;
        }

        .stars .off {
            color: #d1d5db;
        }

        .review-title {
            margin-top: 10px;
            font-weight: 700;
        }

        .review-comment {
            margin-top: 6px;
            font-size: 14px;
            line-height: 1.6;
            color: #4b5563;
        }

        .review-date {
            margin-top: 10px;
            font-size: 12px;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .product-card {
                flex-direction: column;
                padding: 20px;
            }

            .product-image {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Product Details</h1>

        <div class="header-actions">
            <a href="{{ route('products.edit', $product) }}" class="btn">Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-back">Back</a>
        </div>
    </div>

    <div class="product-card">
        <div class="product-image">
            @if ($product->image_path)
                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
            @else
                <div class="image-empty">📦</div>
            @endif
        </div>

        <div class="product-info">
            @if ($product->category)
                <span class="tag">{{ $product->category->name }}</span>
            @endif

            <h2>{{ $product->name }}</h2>

            <p class="description">{{ $product->description }}</p>

            <span class="stock {{ $product->quantity == 0 ? 'out' : ($product->quantity <= 5 ? 'low' : 'in') }}">
                @if ($product->quantity == 0)
                    Out of stock
                @else
                    {{ $product->quantity }} in stock
                @endif
            </span>

            <div class="card-footer">
                <div class="meta">
                    <span>Created: {{ $product->created_at->format('Y-m-d H:i') }}</span>
                    <span>Last updated: {{ $product->updated_at->diffForHumans() }}</span>
                </div>
                <a href="{{ route('products.reviews.create', $product) }}" class="btn btn-review">Add Review</a>
            </div>

        </div>

        @if ($myReview)
            <a href="{{ route('reviews.index') }}" class="my-review">
                <h3>Your Review</h3>

                <div class="stars" title="{{ $myReview->rating }}/5">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $myReview->rating ? 'on' : 'off' }}">★</span>
                    @endfor
                </div>

                @if ($myReview->title)
                    <div class="review-title">{{ $myReview->title }}</div>
                @endif

                @if ($myReview->comment)
                    <p class="review-comment">{{ $myReview->comment }}</p>
                @endif

                <div class="review-date">{{ $myReview->created_at->format('Y-m-d') }}</div>
            </a>
        @endif
    </div>


@endsection
