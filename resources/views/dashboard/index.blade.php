{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .welcome {
            padding: 28px 30px;
            margin-bottom: 26px;
            color: #fff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.35);
        }

        .welcome h1 {
            font-size: 26px;
            margin-bottom: 6px;
        }

        .welcome p {
            font-size: 14px;
            opacity: 0.9;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 22px;
            background: #fff;
            border-radius: 16px;
            color: inherit;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            border-radius: 14px;
        }

        .stat-icon.purple {
            background: #eef0ff;
        }

        .stat-icon.amber {
            background: #fff4d6;
        }

        .stat-card .label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .stat-card .value {
            font-size: 30px;
            font-weight: 700;
            line-height: 1;
        }

        .panel {
            padding: 24px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        .panel h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .review-list {
            list-style: none;
        }

        .review-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-item .product {
            font-weight: 600;
        }

        .review-item .comment {
            font-size: 13px;
            color: #6b7280;
            margin-top: 3px;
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
            padding: 32px 0;
        }

        .stat-card {
            color: inherit;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <section class="welcome">
        <h1>Welcome back, {{ $user->name }} 👋</h1>
        <p>Here's a quick overview of your account.</p>
    </section>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon purple">📦</div>

            <a href="{{ route('products.index') }}" class="stat-card">
                <div>
                    <div class="label">Total Products</div>
                    <div class="value">{{ $productsCount }}</div>
                </div>
            </a>
        </div>

        <div class="stat-card">
            <div class="stat-icon amber">⭐</div>
            <a href="{{ route('reviews.index') }}" class="stat-card">
                <div>
                    <div class="label">Your Reviews</div>
                    <div class="value">{{ $reviewsCount }}</div>
                </div>
            </a>
        </div>
    </section>

    <section class="panel">
        <h2>Your Latest Reviews</h2>

        <ul class="review-list">
            @forelse ($latestReviews as $review)
                <li class="review-item">
                    <div>
                        <div class="product">{{ $review->product->name }}</div>
                        @if ($review->comment)
                            <div class="comment">{{ Str::limit($review->comment, 70) }}</div>
                        @endif
                    </div>

                    <div class="stars" title="{{ $review->rating }}/5">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $review->rating ? 'on' : 'off' }}">★</span>
                        @endfor
                    </div>
                </li>
            @empty
                <li class="empty">No reviews yet</li>
            @endforelse
        </ul>
    </section>
@endsection
