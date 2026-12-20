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
            color: #1E293B;
            background: #FFFFFF;
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.11),
                inset 0 0 0 1px #E2E8F0;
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
            background: radial-gradient(circle, rgba(37, 99, 235, 0.08), transparent 70%);
            pointer-events: none;
        }

        .welcome h1 {
            position: relative;
            z-index: 1;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.4px;
            margin-bottom: 6px;
            color: #0F172A;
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
            background: #2563EB;
            border-radius: 999px;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.22);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .welcome-btn.outline {
            color: #1E293B;
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px #E2E8F0;
            animation: none;
        }

        .welcome-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.22);
            background: #1D4ED8;
        }

        .welcome-btn.outline:hover {
            color: #2563EB;
            background: #FFFFFF;
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(37, 99, 235, 0.25);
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
            background: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.09),
                inset 0 0 0 1px #E2E8F0;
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
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.11),
                inset 0 0 0 1px var(--nav-secondary),
                0 0 28px rgba(37, 99, 235, 0.22);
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
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.35), rgba(14, 165, 233, 0.25));
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.22);
        }

        .stat-icon.amber {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.35), rgba(14, 165, 233, 0.2));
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
            color: #1E293B;
        }

        /* ---------- Panel / Reviews ---------- */
        .panel {
            padding: 26px;
            background: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.09),
                inset 0 0 0 1px #E2E8F0;
            animation: dashRise 0.7s 0.25s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .panel h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1E293B;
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
            border-bottom: 1px solid #E2E8F0;
            border-radius: 12px;
            transition: background 0.2s;
        }

        .breakdown {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .breakdown span {
            padding: 3px 10px;
            font-size: 12px;
            color: var(--nav-muted);
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1px #E2E8F0;
            border-radius: 999px;
            white-space: nowrap;
        }

        .breakdown strong {
            margin-left: 4px;
            color: var(--nav-secondary);
        }

        .review-item:hover {
            background: #F8FAFC;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-item .product {
            font-weight: 600;
            color: #1E293B;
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
            color: #F59E0B;
        }

        .stars .off {
            color: #CBD5E1;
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
    </section>


@endsection
