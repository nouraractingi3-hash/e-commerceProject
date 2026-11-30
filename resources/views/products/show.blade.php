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
            margin-bottom: 22px;
            animation: prodRise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) both;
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

        .header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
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

        .btn-back {
            color: var(--nav-text);
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.14);
            animation: none;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(0, 212, 255, 0.25);
        }

        /* ---------- Product card ---------- */
        .product-card {
            display: flex;
            flex-wrap: wrap;
            gap: 28px;
            padding: 28px;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            border-radius: 22px;
            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.4),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            animation: prodRise 0.7s 0.1s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .product-image {
            width: 320px;
            flex-shrink: 0;
        }

        .product-image img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.06);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.12);
        }

        .image-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            aspect-ratio: 1 / 1;
            font-size: 64px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 18px;
            box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.12);
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .tag {
            display: inline-block;
            padding: 4px 13px;
            margin-bottom: 12px;
            font-size: 12px;
            font-weight: 700;
            color: #c4b5fd;
            background: rgba(124, 92, 255, 0.18);
            box-shadow: inset 0 0 0 1px rgba(124, 92, 255, 0.4);
            border-radius: 999px;
        }

        .product-info h2 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #fff;
            margin-bottom: 10px;
        }

        .price {
            margin-bottom: 18px;
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(90deg, var(--nav-secondary), var(--nav-accent));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .description {
            margin-bottom: 22px;
            font-size: 15px;
            line-height: 1.7;
            color: var(--nav-muted);
        }

        .stock {
            display: inline-block;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 999px;
        }

        .stock.in {
            color: #86efac;
            background: rgba(34, 197, 94, 0.14);
            box-shadow: inset 0 0 0 1px rgba(34, 197, 94, 0.35);
        }

        .stock.low {
            color: #fcd34d;
            background: rgba(245, 158, 11, 0.14);
            box-shadow: inset 0 0 0 1px rgba(245, 158, 11, 0.35);
        }

        .stock.out {
            color: #ff9fb0;
            background: rgba(255, 92, 122, 0.14);
            box-shadow: inset 0 0 0 1px rgba(255, 92, 122, 0.35);
        }

        .meta {
            margin-top: 22px;
            padding-top: 16px;
            font-size: 13px;
            color: var(--nav-muted);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .meta span {
            display: block;
            margin-top: 4px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 12px;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
        }

        .card-footer .meta {
            margin-top: 0;
            padding-top: 0;
            border-top: none;
            font-size: 0.875rem;
            color: var(--nav-muted);
        }

        .card-footer .btn-review {
            margin-left: auto;
            flex-shrink: 0;
        }

        /* ---------- My review ---------- */
        .my-review {
            display: block;
            margin-top: 22px;
            padding: 26px;
            color: inherit;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            border-radius: 20px;
            box-shadow:
                0 12px 40px rgba(0, 0, 0, 0.35),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            transition: transform 0.25s, box-shadow 0.25s;
            animation: prodRise 0.7s 0.2s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .my-review:hover {
            transform: translateY(-4px);
            box-shadow:
                0 18px 50px rgba(0, 0, 0, 0.45),
                inset 0 0 0 1px var(--nav-secondary),
                0 0 28px rgba(0, 212, 255, 0.22);
        }

        .my-review:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
        }

        .my-review h3 {
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .stars {
            font-size: 22px;
            letter-spacing: 2px;
        }

        .stars .on {
            color: #fbbf24;
            text-shadow: 0 0 10px rgba(251, 191, 36, 0.6);
        }

        .stars .off {
            color: rgba(255, 255, 255, 0.2);
        }

        .review-title {
            margin-top: 10px;
            font-weight: 700;
            color: #fff;
        }

        .review-comment {
            margin-top: 6px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--nav-muted);
        }

        .review-date {
            margin-top: 10px;
            font-size: 12px;
            color: var(--nav-muted);
            opacity: 0.8;
        }

        @keyframes prodRise {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: none;
            }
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

        @media (max-width: 480px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .product-info h2 {
                font-size: 24px;
            }

            .price {
                font-size: 28px;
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
            @if ($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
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
