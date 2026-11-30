{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .welcome {
            position: relative;
            overflow: hidden;
            padding: 30px 32px;
            margin-bottom: 26px;
            color: #fff;
            background:
                linear-gradient(135deg, rgba(124, 92, 255, 0.35), rgba(255, 78, 205, 0.18) 60%, rgba(0, 212, 255, 0.18)),
                rgba(255, 255, 255, 0.05);
            -webkit-backdrop-filter: blur(24px) saturate(150%);
            backdrop-filter: blur(24px) saturate(150%);
            border-radius: 22px;
            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.45),
                inset 0 0 0 1px rgba(255, 255, 255, 0.12);
            animation: dashRise 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        /* لمعة ضوء بالزاوية */
        .welcome::after {
            content: "";
            position: absolute;
            top: -90px;
            right: -70px;
            width: 260px;
            height: 260px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.35), transparent 70%);
            pointer-events: none;
        }

        .welcome h1 {
            position: relative;
            z-index: 1;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.4px;
            margin-bottom: 6px;
            background: linear-gradient(90deg, #fff, var(--nav-secondary), var(--nav-accent), #fff);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: navShine 6s linear infinite;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            font-size: 14px;
            color: var(--nav-muted);
        }

        .welcome-actions {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .welcome-btn {
            padding: 10px 22px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(90deg, var(--nav-primary), var(--nav-secondary), var(--nav-accent), var(--nav-primary));
            background-size: 300% 100%;
            border-radius: 999px;
            box-shadow: 0 8px 24px rgba(124, 92, 255, 0.45);
            animation: navFlow 6s linear infinite;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .welcome-btn.outline {
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.3);
            animation: none;
        }

        .welcome-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 212, 255, 0.4);
        }

        .welcome-btn.outline:hover {
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(0, 212, 255, 0.25);
        }

        .welcome-btn:active {
            transform: scale(0.97);
        }

        .welcome-btn:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
        }

        /* ---------- Stats ---------- */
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
            color: inherit;
            text-decoration: none;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            border-radius: 20px;
            box-shadow:
                0 12px 40px rgba(0, 0, 0, 0.35),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            transition: transform 0.25s, box-shadow 0.25s;
            animation: dashRise 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .stat-card:nth-child(3) {
            animation-delay: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 18px 50px rgba(0, 0, 0, 0.45),
                inset 0 0 0 1px var(--nav-secondary),
                0 0 28px rgba(0, 212, 255, 0.22);
        }

        .stat-card:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            border-radius: 16px;
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, rgba(124, 92, 255, 0.35), rgba(255, 78, 205, 0.25));
            box-shadow: 0 6px 20px rgba(124, 92, 255, 0.35);
        }

        .stat-icon.amber {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.35), rgba(255, 78, 205, 0.2));
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
        }

        .stat-card .label {
            font-size: 13px;
            color: var(--nav-muted);
            margin-bottom: 4px;
        }

        .stat-card .value {
            font-size: 30px;
            font-weight: 800;
            line-height: 1;
            color: #fff;
        }

        /* ---------- Panel / Reviews ---------- */
        .panel {
            padding: 26px;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            border-radius: 20px;
            box-shadow:
                0 12px 40px rgba(0, 0, 0, 0.35),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            animation: dashRise 0.7s 0.25s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .panel h2 {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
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
            padding: 16px 12px;
            margin: 0 -12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            transition: background 0.2s;
        }

        .review-item:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-item .product {
            font-weight: 600;
            color: #fff;
        }

        .review-item .comment {
            font-size: 13px;
            color: var(--nav-muted);
            margin-top: 3px;
        }

        .stars {
            white-space: nowrap;
            font-size: 16px;
            letter-spacing: 1px;
        }

        .stars .on {
            color: #fbbf24;
            text-shadow: 0 0 10px rgba(251, 191, 36, 0.6);
        }

        .stars .off {
            color: rgba(255, 255, 255, 0.2);
        }

        .empty {
            text-align: center;
            color: var(--nav-muted);
            padding: 32px 0;
        }

        @keyframes dashRise {
            from {
                opacity: 0;
                transform: translateY(22px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @media (max-width: 480px) {
            .welcome {
                padding: 24px 20px;
            }

            .welcome h1 {
                font-size: 24px;
            }

            .review-item {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
@endpush

@section('content')
    <section class="welcome">
        @auth
            <h1>Welcome back, {{ $user->name }} 👋</h1>
            <p>Here's a quick overview of your account.</p>
        @else
            <h1>Welcome to our store 👋</h1>
            <p>Browse our products. Log in to write reviews.</p>

            <div class="welcome-actions">
                <a href="{{ route('showLogin') }}" class="welcome-btn">Log in</a>
                <a href="{{ route('showRegister') }}" class="welcome-btn outline">Register</a>
            </div>
        @endauth
    </section>

    <section class="stats">

        <a href="{{ route('products.index') }}" class="stat-card">
            <div class="stat-icon purple">📦</div>
            <div>
                <div class="label">Total Products</div>
                <div class="value">{{ $productsCount }}</div>
            </div>
        </a>

        @auth
            <a href="{{ route('reviews.index') }}" class="stat-card">
                <div class="stat-icon amber">⭐</div>
                <div>
                    <div class="label">Your Reviews</div>
                    <div class="value">{{ $reviewsCount }}</div>
                </div>
            </a>
        @endauth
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
