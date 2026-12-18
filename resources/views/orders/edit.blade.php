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
            background: linear-gradient(90deg, #fff, var(--nav-secondary), var(--nav-accent), #fff);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: navShine 6s linear infinite;
        }

        .btn {
            display: inline-block;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(90deg, var(--nav-primary), var(--nav-secondary), var(--nav-accent), var(--nav-primary));
            background-size: 300% 100%;
            border: none;
            border-radius: 12px;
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

        .btn-back {
            animation: none;
            background-size: auto;
            color: var(--nav-text);
            background: rgba(255, 255, 255, 0.06);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.15);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.3);
        }

        .form-card {
            max-width: 680px;
            padding: 28px;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            backdrop-filter: blur(22px) saturate(150%);
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.35), inset 0 0 0 1px rgba(255, 255, 255, 0.1);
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
            color-scheme: dark;
            background: rgba(255, 255, 255, 0.06);
            border: none;
            border-radius: 12px;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.12);
            outline: none;
            transition: box-shadow 0.2s;
        }

        .field select:focus {
            box-shadow: inset 0 0 0 1px var(--nav-secondary), 0 0 0 3px rgba(0, 212, 255, 0.18);
        }

        .field .invalid {
            box-shadow: inset 0 0 0 1px #ff5c7a;
        }

        .error {
            margin-top: 5px;
            font-size: 13px;
            color: #ff9fb0;
        }

        .estimate {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 16px;
            margin: 20px 0 6px;
            color: var(--nav-text);
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        .estimate strong {
            font-size: 18px;
            color: #fff;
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
