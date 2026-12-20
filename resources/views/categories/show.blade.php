{{-- resources/views/categories/show.blade.php --}}
@extends('layouts.app')

@section('title', $category->name)

@push('styles')
    <style>
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
            animation: showRise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #0F172A;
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
            background: #2563EB;
            border: none;
            border-radius: 12px;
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

        .btn-back {
            color: var(--nav-text);
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px #E2E8F0;
            animation: none;
        }

        .btn-back:hover {
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(37, 99, 235, 0.25);
        }

        /* ---------- Card ---------- */
        .card {
            padding: 28px;
            margin-bottom: 22px;
            background: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.09),
                inset 0 0 0 1px #E2E8F0;
            animation: showRise 0.7s 0.1s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .card:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .card h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 14px;
        }

        /* ---------- Details ---------- */
        .detail {
            display: flex;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #E2E8F0;
        }

        .detail:last-child {
            border-bottom: none;
        }

        .detail .label {
            width: 130px;
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--nav-secondary);
        }

        .detail .value {
            font-size: 14px;
            line-height: 1.6;
            color: var(--nav-text);
        }

        .title-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cover-circle {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #FFFFFF;
            box-shadow: 0 0 0 2px #2563EB, 0 8px 24px rgba(37, 99, 235, 0.25);
        }

        .cover-empty {
            display: grid;
            place-items: center;
            font-size: 26px;
            background: #F8FAFC;
        }

        /* ---------- Table ---------- */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 13px 14px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-align: left;
            text-transform: uppercase;
            color: var(--nav-secondary);
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            font-size: 14px;
            color: var(--nav-text);
            border-bottom: 1px solid #E2E8F0;
        }

        .file-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .link-chip {
            display: inline-block;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #0369A1;
            text-decoration: none;
            background: rgba(37, 99, 235, 0.1);
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.35);
            border-radius: 999px;
            transition: background 0.25s, box-shadow 0.25s, transform 0.2s;
        }

        .link-chip:hover {
            background: rgba(37, 99, 235, 0.18);
            box-shadow: inset 0 0 0 1px var(--nav-secondary), 0 0 18px rgba(37, 99, 235, 0.3);
            transform: translateY(-1px);
        }

        .muted {
            color: var(--nav-muted);
            opacity: 0.8;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: rgba(37, 99, 235, 0.06);
        }

        .empty {
            text-align: center;
            color: var(--nav-muted);
            padding: 34px 0;
        }

        @keyframes showRise {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: none;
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

            .card {
                padding: 22px 18px;
            }

            .detail {
                flex-direction: column;
                gap: 4px;
            }

            .detail .label {
                width: auto;
            }
        }
    </style>
@endpush

@section('content')
    @php $cover = $category->getFirstMediaUrl('cover'); @endphp

    <div class="page-header">
        <div class="title-wrap">
            @if ($cover)
                <img src="{{ $cover }}" alt="{{ $category->name }}" class="cover-circle">
            @else
                <div class="cover-circle cover-empty">🗂</div>
            @endif

            <h1>{{ $category->name }}</h1>
        </div>

        <div class="header-actions">
            <a href="{{ route('categories.edit', $category) }}" class="btn">Edit</a>
            <a href="{{ route('categories.index') }}" class="btn btn-back">Back</a>
        </div>
    </div>

    <div class="card">
        <h2>Details</h2>
        <div class="detail">
            <div class="label">Name</div>
            <div class="value">{{ $category->name }}</div>
        </div>
        <div class="detail">
            <div class="label">Description</div>
            <div class="value">{{ $category->description }}</div>
        </div>
    </div>

    <div class="card">
        <h2>Products ({{ $category->products->count() }})</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($category->products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty">No products in this category</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
