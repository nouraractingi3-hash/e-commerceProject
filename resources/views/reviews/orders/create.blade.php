@extends('layouts.app')

@section('content')
    <style>
        /* ---------- Page ---------- */
        .review-page {
            max-width: 800px;
        }

        .review-page-title {
            font-weight: 800;
            letter-spacing: -0.4px;
            margin-bottom: 1rem;
            background: linear-gradient(90deg, #fff, var(--nav-secondary), var(--nav-accent), #fff);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: navShine 6s linear infinite;
        }

        .page-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px;
        }

        /* ---------- Card ---------- */
        .review-card {
            border: 0;
            border-radius: 22px;
            overflow: hidden;
            color: var(--nav-text);
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.4),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            animation: revRise 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .review-card-header {
            position: relative;
            padding: 1.4rem 1.5rem;
            color: #fff;
            background:
                linear-gradient(135deg, rgba(124, 92, 255, 0.4), rgba(255, 78, 205, 0.2) 60%, rgba(0, 212, 255, 0.2));
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .review-card-header h4 {
            margin: 0;
            font-weight: 700;
            color: #fff;
        }

        .review-card-header .review-category {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.2rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: #c4b5fd;
            background: rgba(124, 92, 255, 0.18);
            box-shadow: inset 0 0 0 1px rgba(124, 92, 255, 0.4);
            border-radius: 50px;
        }

        .review-card-body {
            padding: 1.75rem 1.5rem;
        }

        /* ---------- Form groups ---------- */
        .review-group {
            margin-bottom: 1.5rem;
        }

        .review-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.4px;
            color: var(--nav-muted);
            transition: color 0.25s;
        }

        .review-group:focus-within .review-label {
            color: var(--nav-secondary);
        }

        /* specificity أعلى لتغلب على Bootstrap form-control */
        .review-card .review-input,
        .review-card .review-textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            font-family: inherit;
            color: #fff;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background-color 0.25s, transform 0.25s;
        }

        .review-card .review-input::placeholder,
        .review-card .review-textarea::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .review-card .review-input:focus,
        .review-card .review-textarea:focus {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.09);
            border-color: var(--nav-secondary);
            box-shadow: 0 0 0 4px rgba(0, 212, 255, 0.15), 0 0 24px rgba(0, 212, 255, 0.25);
            transform: translateY(-1px);
        }

        .review-card .review-input.is-invalid,
        .review-card .review-textarea.is-invalid {
            border-color: #ff5c7a;
            box-shadow: 0 0 0 4px rgba(255, 92, 122, 0.15);
            background-image: none;
        }

        .review-textarea {
            resize: vertical;
            min-height: 130px;
        }

        .review-error {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 0.5rem;
            padding: 9px 12px;
            font-size: 0.85rem;
            line-height: 1.4;
            color: #ffb3c0;
            background: rgba(255, 92, 122, 0.1);
            border: 1px solid rgba(255, 92, 122, 0.3);
            border-radius: 10px;
            animation: revShake 0.4s;
        }

        .review-error::before {
            content: "!";
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            display: grid;
            place-items: center;
            margin-top: 1px;
            font-size: 12px;
            font-weight: 800;
            color: #fff;
            background: #ff5c7a;
            border-radius: 50%;
        }

        /* ---------- Stars ---------- */
        .review-rating-box {
            display: inline-block;
            padding: 0.6rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
        }

        .star-rating {
            display: inline-flex;
            flex-direction: row-reverse;
            gap: 6px;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            font-size: 2.1rem;
            line-height: 1;
            color: rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: color 0.15s, transform 0.15s, text-shadow 0.15s;
        }

        .star-rating label:hover {
            transform: scale(1.2);
        }

        .star-rating label:hover,
        .star-rating label:hover~label,
        .star-rating input:checked~label {
            color: #fbbf24;
            text-shadow: 0 0 14px rgba(251, 191, 36, 0.6);
        }

        /* ---------- Actions ---------- */
        .review-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* نفس الحجم للزرين */
        .review-actions .btn {
            min-width: 130px;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            line-height: 1.2;
            text-align: center;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, background 0.25s, color 0.25s;
        }

        /* Submit */
        .review-btn-submit {
            color: #fff;
            background: linear-gradient(90deg, var(--nav-primary), var(--nav-secondary), var(--nav-accent), var(--nav-primary));
            background-size: 300% 100%;
            box-shadow: 0 8px 24px rgba(124, 92, 255, 0.4);
            animation: navFlow 6s linear infinite;
        }

        .review-btn-submit:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 212, 255, 0.4);
        }

        .review-btn-submit:active {
            transform: scale(0.97);
        }

        /* Cancel */
        .btn-cancel {
            color: var(--nav-text);
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.14);
        }

        .btn-cancel:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(0, 212, 255, 0.25);
            transform: translateY(-2px);
        }

        .btn-cancel:active {
            transform: scale(0.97);
        }

        .review-btn-submit:focus-visible,
        .btn-cancel:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
        }

        /* ---------- زر الرجوع ---------- */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 18px 6px 6px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            color: var(--nav-text);
            text-decoration: none;
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            transition: background 0.25s, box-shadow 0.25s, transform 0.2s;
        }

        .btn-back .arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            font-size: 16px;
            color: #fff;
            background: linear-gradient(135deg, var(--nav-primary), var(--nav-accent));
            border-radius: 50%;
            box-shadow: 0 4px 14px rgba(124, 92, 255, 0.5);
            transition: transform 0.2s;
        }

        .btn-back:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(0, 212, 255, 0.25);
            transform: translateY(-1px);
        }

        .btn-back:hover .arrow {
            transform: translateX(-3px);
        }

        .btn-back:active {
            transform: scale(0.97);
        }

        .btn-back:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
        }

        /* ---------- الحركات ---------- */
        @keyframes revRise {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes revShake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        @media (max-width: 480px) {
            .review-card-body {
                padding: 1.4rem 1.1rem;
            }

            .review-actions {
                flex-direction: column-reverse;
            }

            .review-actions .btn {
                width: 100%;
            }
        }
    </style>

    <div class="container review-page">
        <h2 class="review-page-title">Add Review</h2>

        <div class="page-actions">
            <a href="{{ route('orders.show', $order) }}" class="btn-back">
                <span class="arrow">←</span>
                <span>Back</span>
            </a>
        </div>

        <div class="card review-card">
            <div class="review-card-header">
                <h4>{{ $order->name }}</h4>
            </div>

            <div class="review-card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('orders.reviews.store', $order) }}">
                    @csrf

                    {{-- Rating --}}
                    <div class="review-group">
                        <label class="review-label">Rating</label>
                        <div class="review-rating-box">
                            <div class="star-rating">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" id="star{{ $i }}"
                                        value="{{ $i }}" @checked(old('rating') == $i)>
                                    <label for="star{{ $i }}" title="{{ $i }} stars">&#9733;</label>
                                @endfor
                            </div>
                        </div>
                        @error('rating')
                            <div class="review-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Title --}}
                    <div class="review-group">
                        <label for="title" class="review-label">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            class="form-control review-input @error('title') is-invalid @enderror"
                            placeholder="Summarize your review in a few words">
                        @error('title')
                            <div class="review-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Comment --}}
                    <div class="review-group">
                        <label for="comment" class="review-label">Comment</label>
                        <textarea name="comment" id="comment" rows="5"
                            class="form-control review-textarea @error('comment') is-invalid @enderror"
                            placeholder="Share your experience with this product...">{{ old('comment') }}</textarea>
                        @error('comment')
                            <div class="review-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="review-actions">
                        <button type="button" class="btn btn-cancel"
                            onclick="window.location.href='{{ route('orders.show', $order) }}'">
                            Cancel
                        </button>
                        <button type="submit" class="btn review-btn-submit">Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
