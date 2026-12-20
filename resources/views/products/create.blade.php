{{-- resources/views/products/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Product')

@push('styles')
    <style>
        .page-header {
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
            max-width: 640px;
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

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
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

        .field input[type="text"],
        .field input[type="number"],
        .field select,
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
            min-height: 120px;
            resize: vertical;
        }

        .field input:focus,
        .field select:focus,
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

        /* ---------- select ---------- */
        .field select {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            padding-right: 44px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5.5 7.5l4.5 4.5 4.5-4.5' stroke='%2300d4ff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        .field select option {
            background: #FFFFFF;
            color: var(--nav-text);
        }

        /* ---------- number ---------- */
        .field input[type="number"] {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        .field input[type="number"]::-webkit-inner-spin-button,
        .field input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* ---------- file ---------- */
        .field input[type="file"] {
            width: 100%;
            padding: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--nav-muted);
            background: #F8FAFC;
            border: 1.5px dashed #E2E8F0;
            border-radius: 14px;
            cursor: pointer;
            transition: border-color 0.25s, background 0.25s;
        }

        .field input[type="file"]:hover {
            border-color: var(--nav-secondary);
            background: rgba(37, 99, 235, 0.06);
        }

        .field input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            color: #fff;
            background: #2563EB;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .field input[type="file"]::file-selector-button:hover {
            opacity: 0.85;
        }

        /* معاينة الصورة (بتنعرض بالـ JS بعد الاختيار) */
        .preview {
            display: none;
            width: 140px;
            height: 140px;
            margin-top: 12px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.11), 0 0 0 1px #E2E8F0;
        }

        /* ---------- Gallery ---------- */
        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 10px;
        }

        .gallery-grid:empty {
            display: none;
        }

        .gallery-item {
            position: relative;
            width: 92px;
        }

        .gallery-item img {
            display: block;
            width: 92px;
            height: 92px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 0 0 1px #E2E8F0;
        }

        .gallery-item label {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            font-size: 12px;
            color: #F43F5E;
            cursor: pointer;
        }

        .gallery-item input[type="checkbox"] {
            width: auto;
            accent-color: #F43F5E;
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
            .row {
                grid-template-columns: 1fr;
            }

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
        <h1>Add Product</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="field">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    class="@error('name') invalid @enderror" required autofocus>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="@error('description') invalid @enderror" required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="price_now">Price Now</label>

                <input type="number" name="price_now" id="price_now" step="0.01" value="{{ old('price_now') }}"
                    class="@error('price_now') invalid @enderror" required>

                @error('price_now')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <div class="field">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 0) }}" min="0"
                        class="@error('quantity') invalid @enderror" required>
                    @error('quantity')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="field">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="@error('category_id') invalid @enderror" required>
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="thumbnail">Image</label>

                <img id="preview" class="current-image" style="display:none" alt="Preview">

                <input type="file" name="thumbnail" id="thumbnail" accept="image/*">

                @error('thumbnail')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="gallery">Gallery (optional, up to 5 images)</label>

                <div id="galleryPreview" class="gallery-grid"></div>

                <input type="file" name="gallery[]" id="gallery" accept="image/jpeg,image/png,image/webp" multiple>
                <p class="hint">Hold Ctrl (or Cmd) to select several images at once.</p>

                @foreach (collect($errors->get('gallery'))->merge(collect($errors->get('gallery.*'))->flatten()) as $message)
                    <p class="error">{{ $message }}</p>
                @endforeach
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Save Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('thumbnail').addEventListener('change', function() {
            const preview = document.getElementById('preview');
            const file = this.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });

        document.getElementById('gallery').addEventListener('change', function() {
            const box = document.getElementById('galleryPreview');
            box.innerHTML = '';

            if (this.files.length > 5) {
                this.value = '';
                box.innerHTML = '<p class="error">You can upload up to 5 gallery images.</p>';
                return;
            }

            Array.from(this.files).forEach(file => {
                const item = document.createElement('div');
                item.className = 'gallery-item';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                item.appendChild(img);
                box.appendChild(item);
            });
        });
    </script>
@endpush
