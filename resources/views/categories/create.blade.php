{{-- resources/views/categories/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Category')

@push('styles')
    <style>
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
            animation: formRise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) both;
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

        /* ---------- Form card ---------- */
        .form-card {
            max-width: 600px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            border-radius: 22px;
            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.4),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            animation: formRise 0.7s 0.1s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.4px;
            color: var(--nav-muted);
            transition: color 0.25s;
        }

        .field:focus-within label {
            color: var(--nav-secondary);
        }

        .field input,
        .field textarea {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            font-family: inherit;
            color: #fff;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background-color 0.25s, transform 0.25s;
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .field input:focus,
        .field textarea:focus {
            background-color: rgba(255, 255, 255, 0.09);
            border-color: var(--nav-secondary);
            box-shadow: 0 0 0 4px rgba(0, 212, 255, 0.15), 0 0 24px rgba(0, 212, 255, 0.25);
            transform: translateY(-1px);
        }

        .field .invalid {
            border-color: #ff5c7a;
            box-shadow: 0 0 0 4px rgba(255, 92, 122, 0.15);
        }

        .field input:-webkit-autofill {
            -webkit-text-fill-color: #fff;
            -webkit-box-shadow: 0 0 0 1000px #15152b inset;
            transition: background-color 9999s;
        }

        /* ---------- Errors ---------- */
        .error {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 8px;
            padding: 9px 12px;
            font-size: 13px;
            line-height: 1.4;
            color: #ffb3c0;
            background: rgba(255, 92, 122, 0.1);
            border: 1px solid rgba(255, 92, 122, 0.3);
            border-radius: 10px;
            animation: formShake 0.4s;
        }

        .error::before {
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

        /* ---------- Buttons ---------- */
        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 8px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(90deg, var(--nav-primary), var(--nav-secondary), var(--nav-accent), var(--nav-primary));
            background-size: 300% 100%;
            border: none;
            border-radius: 14px;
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

        .btn-cancel {
            color: var(--nav-text);
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.14);
            animation: none;
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(0, 212, 255, 0.25);
        }

        @keyframes formRise {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes formShake {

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

        @media (max-width: 600px) {
            .form-card {
                padding: 22px 18px;
            }

            .page-header h1 {
                font-size: 22px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Add Category</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('categories.store') }}" method="post"
            enctype="multipart/form-data">
            @csrf

            <div class="field">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="@error('name') invalid @enderror" autofocus>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
    </div>

    <div class="field">
        <label for="description">Description</label>
        <textarea name="description" id="description" maxlength="255" class="@error('description') invalid @enderror" required>{{ old('description') }}</textarea>
        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="cv">CV (PDF or Word, max 2 MB)</label>
        <input type="file" id="cv" name="cv" class="{{ $errors->has('cv') ? 'invalid' : '' }}">
        @error('cv')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="github_url">GitHub URL (optional)</label>
        <input type="url" id="github_url" name="github_url" value="{{ old('github_url') }}"
            placeholder="https://github.com/username" class="{{ $errors->has('github_url') ? 'invalid' : '' }}">
        @error('github_url')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Save Category</button>
        <a href="{{ route('categories.index') }}" class="btn btn-cancel">Cancel</a>
    </div>
    </form>
    </div>
@endsection
