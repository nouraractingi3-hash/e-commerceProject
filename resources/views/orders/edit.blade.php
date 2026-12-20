{{-- resources/views/orders/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Order #' . $order->id)

@push('styles')
    <style>
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
            animation: tblRise 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #0F172A;
        }

        .btn {
            display: inline-block;
            padding: 11px 22px;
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

        .btn-back {
            animation: none;
            background-size: auto;
            color: var(--nav-text);
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1px #E2E8F0;
        }

        .btn-back:hover {
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1px #E2E8F0;
        }

        .form-card {
            max-width: 680px;
            padding: 28px;
            background: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.09), inset 0 0 0 1px #E2E8F0;
            animation: tblRise 0.7s 0.1s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .field {
            margin-bottom: 20px;
        }

        .field>label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: var(--nav-secondary);
        }

        .field select {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            font-family: inherit;
            color: var(--nav-text);
            color-scheme: light;
            background: #F8FAFC;
            border: none;
            border-radius: 12px;
            box-shadow: inset 0 0 0 1px #E2E8F0;
            outline: none;
            transition: box-shadow 0.2s;
        }

        .field select:focus {
            box-shadow: inset 0 0 0 1px var(--nav-secondary), 0 0 0 3px rgba(37, 99, 235, 0.18);
        }

        .field .invalid {
            box-shadow: inset 0 0 0 1px #F43F5E;
        }

        .error {
            margin-top: 5px;
            font-size: 13px;
            color: #E11D48;
        }

        .estimate {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 16px;
            margin: 20px 0 6px;
            color: var(--nav-text);
            background: #F8FAFC;
            border-radius: 12px;
            box-shadow: inset 0 0 0 1px #E2E8F0;
        }

        .estimate strong {
            font-size: 18px;
            color: #1E293B;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        @keyframes tblRise {
            from {
            opacity: 0;
            transform: translateY(18px);
        }

            to {
            opacity: 1;
            transform: none;
        }
        }

        @media (max-width: 600px) {
            .page-header h1 {
            font-size: 22px;
        }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Edit Order #{{ $order->id }}</h1>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-back">← Back</a>
    </div>

    <div class="form-card">
        <form action="{{ route('orders.update', $order) }}" method="post">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="address_id">Delivery address</label>
                <select name="address_id" id="address_id" class="@error('address_id') invalid @enderror" required>
                    @foreach ($addresses as $address)
                        <option value="{{ $address->id }}"
                            {{ old('address_id', $order->address_id) == $address->id ? 'selected' : '' }}>
                            {{ $address->street }}, {{ $address->building_number }}, {{ $address->city }}
                        </option>
                    @endforeach
                </select>
                @error('address_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select name="status" id="status" class="@error('status') invalid @enderror" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}"
                            {{ old('status', $order->status) === $status->value ? 'selected' : '' }}>
                            {{ ucfirst($status->value) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="estimate">
                <span>Order total</span>
                <strong>${{ number_format($order->total, 2) }}</strong>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Update Order</button>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-back">Cancel</a>
            </div>
        </form>
    </div>
@endsection
