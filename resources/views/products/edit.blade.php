{{-- resources/views/products/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Product')

@push('styles')
    <style>
        .page-header {
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .form-card {
            max-width: 640px;
            padding: 28px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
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
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        .field input[type="text"],
        .field input[type="number"],
        .field select,
        .field textarea {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            font-family: inherit;
            background: #fff;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field textarea {
            min-height: 120px;
            resize: vertical;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .field .invalid {
            border-color: #ef4444;
        }

        .field input[type="file"] {
            font-size: 14px;
        }

        .current-image {
            display: block;
            width: 140px;
            height: 140px;
            margin-bottom: 10px;
            object-fit: cover;
            border-radius: 12px;
        }

        .hint {
            margin-top: 6px;
            font-size: 12px;
            color: #9ca3af;
        }

        .error {
            margin-top: 5px;
            font-size: 13px;
            color: #ef4444;
        }

        .form-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            font-size: 15px;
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

        .btn-cancel {
            color: #374151;
            background: #e5e7eb;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Edit Product</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('products.update', $product) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                    class="@error('name') invalid @enderror" required autofocus>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="@error('description') invalid @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <div class="field">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity) }}"
                        min="0" class="@error('quantity') invalid @enderror">
                    @error('quantity')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="field">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="@error('category_id') invalid @enderror">
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="image">Image</label>

                @if ($product->image_path)
                    <img id="preview" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                        class="current-image">
                @else
                    <img id="preview" class="current-image" style="display:none" alt="Preview">
                @endif

                <input type="file" name="image" id="image" accept="image/*">

                @error('image')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Update Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('image').addEventListener('change', function() {
            const preview = document.getElementById('preview');
            const file = this.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
    </script>
@endpush
