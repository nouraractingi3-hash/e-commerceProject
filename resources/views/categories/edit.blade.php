{{-- resources/views/categories/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Category')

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
            color: #0F172A;
        }

        /* ---------- Form card ---------- */
        .form-card {
            max-width: 600px;
            padding: 30px;
            background: #FFFFFF;
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.1),
                inset 0 0 0 1px #E2E8F0;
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
            color: #1E293B;
            background-color: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background-color 0.25s, transform 0.25s;
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: #94A3B8;
        }

        .field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .field input:focus,
        .field textarea:focus {
            background-color: #F8FAFC;
            border-color: var(--nav-secondary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15), 0 0 24px rgba(37, 99, 235, 0.25);
            transform: translateY(-1px);
        }

        .field .invalid {
            border-color: #F43F5E;
            box-shadow: 0 0 0 4px rgba(244, 63, 94, 0.15);
        }

        .field input:-webkit-autofill {
            -webkit-text-fill-color: #1E293B;
            -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset;
            transition: background-color 9999s;
        }

        .cover-row {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .cover-circle {
            width: 72px;
            height: 72px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #FFFFFF;
            box-shadow: 0 0 0 2px #2563EB, 0 8px 24px rgba(37, 99, 235, 0.25);
        }

        .hint {
            display: block;
            margin-top: 8px;
            font-size: 12px;
            color: var(--nav-muted);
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
            color: #E11D48;
            background: rgba(244, 63, 94, 0.1);
            border: 1px solid rgba(244, 63, 94, 0.3);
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
            background: #F43F5E;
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
            background: #2563EB;
            border: none;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.22);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.22);
            background: #1D4ED8;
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
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px #E2E8F0;
            animation: none;
        }

        .btn-cancel:hover {
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(37, 99, 235, 0.25);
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
        <h1>Edit Category</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('categories.update', $category) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                    class="@error('name') invalid @enderror" required autofocus>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea name="description" id="description" maxlength="255" class="@error('description') invalid @enderror" required>{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            @php $cover = $category->getFirstMediaUrl('cover'); @endphp

            <div class="field">
                <label for="cover">Cover Image</label>

                <div class="cover-row">
                    @if ($cover)
                        <img src="{{ $cover }}" alt="{{ $category->name }}" id="coverPreview" class="cover-circle">
                    @else
                        <img id="coverPreview" class="cover-circle" alt="" style="display:none;">
                    @endif

                    <input type="file" name="cover" id="cover" accept="image/*"
                        class="@error('cover') invalid @enderror">
                </div>

                @error('cover')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Update Category</button>
                <a href="{{ route('categories.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('cover').addEventListener('change', e => {
            const file = e.target.files[0];
            if (!file) return;
            const img = document.getElementById('coverPreview');
            img.src = URL.createObjectURL(file);
            img.style.display = 'block';
        });
    </script>
@endsection
