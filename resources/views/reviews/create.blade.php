@extends('layouts.app')

@section('content')
    <style>
        /* ---------- Page ---------- */
        .review-page {
            max-width: 800px;
        }

        .review-page-title {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* ---------- Card ---------- */
        .review-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .07);
            overflow: hidden;
        }

        .review-card-header {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: #fff;
            padding: 1.25rem 1.5rem;
        }

        .review-card-header h4 {
            margin: 0;
            font-weight: 600;
        }

        .review-card-header .review-category {
            display: inline-block;
            margin-top: .4rem;
            padding: .15rem .65rem;
            font-size: .8rem;
            background: rgba(255, 255, 255, .2);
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
            margin-bottom: .5rem;
            font-weight: 600;
            color: #343a40;
        }

        .review-input,
        .review-textarea {
            border: 1.5px solid #dee2e6;
            border-radius: 10px;
            padding: .7rem 1rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .review-input:focus,
        .review-textarea:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
        }

        .review-textarea {
            resize: vertical;
            min-height: 130px;
        }

        .review-error {
            margin-top: .35rem;
            font-size: .85rem;
            color: #dc3545;
        }

        /* ---------- Stars ---------- */
        .review-rating-box {
            display: inline-block;
            padding: .6rem 1rem;
            background: #f8f9fa;
            border: 1.5px solid #e9ecef;
            border-radius: 10px;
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
            color: #dee2e6;
            cursor: pointer;
            line-height: 1;
            transition: color .15s, transform .15s;
        }

        .star-rating label:hover {
            transform: scale(1.2);
        }

        .star-rating label:hover,
        .star-rating label:hover~label,
        .star-rating input:checked~label {
            color: #ffc107;
        }

        /* ---------- Actions ---------- */
        .review-actions {
            display: flex;
            justify-content: flex-end;
            gap: .6rem;
            padding-top: 1rem;
            border-top: 1px solid #f1f3f5;
        }

        .review-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f0f1f3;
        }

        /* نفس الحجم للزرين */
        .review-actions .btn {
            min-width: 130px;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            line-height: 1.2;
            text-align: center;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s, background .2s, color .2s;
        }

        /* Submit */
        .review-btn-submit {
            color: #fff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .review-btn-submit:hover {
            opacity: 1;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(102, 126, 234, .4);
        }

        .review-btn-submit:active {
            transform: scale(.97);
            box-shadow: none;
        }

        .page-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px; 
        }



        /* Cancel */
        .btn-cancel {
            color: #4b5563;
            background: #fff;
            box-shadow: inset 0 0 0 1.5px #d1d5db;
        }

        .btn-cancel:hover {
            color: #1f2937;
            background: #f3f4f6;
            box-shadow: inset 0 0 0 1.5px #9ca3af;
            opacity: 1;
        }

        .btn-cancel:active {
            transform: scale(.97);
        }

        .review-btn-submit:focus-visible,
        .btn-cancel:focus-visible {
            outline: 3px solid rgba(102, 126, 234, .35);
            outline-offset: 2px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 18px 6px 6px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            color: #4f46e5;
            text-decoration: none;
            background: #eef0ff;
            border-radius: 999px;
            transition: background 0.2s, box-shadow 0.2s, transform 0.1s;
        }

        .btn-back .arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            font-size: 16px;
            color: #fff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            transition: transform 0.2s;
        }

        .btn-back:hover {
            background: #e0e3ff;
            box-shadow: 0 6px 14px rgba(102, 126, 234, 0.25);
        }

        .btn-back:hover .arrow {
            transform: translateX(-3px);
        }

        .btn-back:active {
            transform: scale(0.97);
        }

        .btn-back:focus-visible {
            outline: 3px solid rgba(102, 126, 234, 0.35);
            outline-offset: 2px;
        }

        @media (max-width: 480px) {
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
            <a href="{{ route('products.show', $product) }}" class="btn-back">
                <span class="arrow">←</span>
                <span>Back</span>
            </a>
        </div>

        <div class="card review-card">
            <div class="review-card-header">
                <h4>{{ $product->name }}</h4>
                <span class="review-category">{{ $product->category->name }}</span>
            </div>

            <div class="review-card-body">
                <form method="POST" action="{{ route('products.reviews.store', $product) }}">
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
                            onclick="window.location.href='{{ route('products.show', $product) }}'">
                            Cancel
                        </button>
                        <button type="submit" class="btn review-btn-submit">Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
