{{-- resources/views/orders/create.blade.php --}}
@extends('layouts.app')

@section('title', 'New Order')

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

        .field select,
        .field input[type="text"],
        .field input[type="number"] {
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

        .field select:focus,
        .field input:focus {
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

        .hint {
            margin-top: 6px;
            font-size: 12px;
            color: var(--nav-muted);
        }

        .item-row {
            display: grid;
            grid-template-columns: 1fr 110px 42px;
            gap: 10px;
            margin-bottom: 10px;
        }

        .row-remove {
            color: #ff9fb0;
            background: rgba(255, 92, 122, 0.12);
            border: none;
            border-radius: 12px;
            box-shadow: inset 0 0 0 1px rgba(255, 92, 122, 0.35);
            cursor: pointer;
            transition: background 0.2s;
        }

        .row-remove:hover {
            background: rgba(255, 92, 122, 0.22);
        }

        .btn-ghost {
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            color: var(--nav-secondary);
            background: rgba(0, 212, 255, 0.08);
            border: none;
            border-radius: 10px;
            box-shadow: inset 0 0 0 1px rgba(0, 212, 255, 0.3);
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-ghost:hover {
            background: rgba(0, 212, 255, 0.16);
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
            .item-row {
                grid-template-columns: 1fr 90px 42px;
            }

            .page-header h1 {
                font-size: 22px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $rows = old('items', [['product_id' => '', 'quantity' => 1]]);
        $nextIndex = count($rows) ? max(array_keys($rows)) + 1 : 0;
    @endphp

    <div class="page-header">
        <h1>New Order</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-back">← Back</a>
    </div>

    <div class="form-card">
        @if ($errors->any())
            <div class="review-error" style="margin-bottom: 1.25rem;">
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif
        <form action="{{ route('orders.store') }}" method="post">
            @csrf

            <div class="field">
                <label for="address_id">Delivery address</label>
                <select name="address_id" id="address_id" class="@error('address_id') invalid @enderror" required>
                    <option value="">Select an address</option>
                    @foreach ($addresses as $address)
                        <option value="{{ $address->id }}" {{ old('address_id') == $address->id ? 'selected' : '' }}>
                            {{ $address->street }}, {{ $address->building_number }}, {{ $address->city }}
                        </option>
                    @endforeach
                </select>
                @error('address_id')
                    <p class="error">{{ $message }}</p>
                @enderror
                @if ($addresses->isEmpty())
                    <p class="hint">You have no saved addresses yet.</p>
                @endif
            </div>

            <div class="field">
                <label>Products</label>

                <div id="items">
                    @foreach ($rows as $i => $row)
                        <div class="item-row">
                            <select name="items[{{ $i }}][product_id]" class="item-product" required>
                                <option value="">Select a product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price_now }}"
                                        {{ ($row['product_id'] ?? '') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} — ${{ number_format($product->price_now, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="items[{{ $i }}][quantity]"
                                value="{{ $row['quantity'] ?? 1 }}" min="1" class="item-qty" required>
                            <button type="button" class="row-remove" aria-label="Remove">✕</button>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn-ghost" id="addItem">+ Add product</button>

                @error('items')
                    <p class="error">{{ $message }}</p>
                @enderror
                @foreach ($errors->get('items.*') as $messages)
                    @foreach ($messages as $message)
                        <p class="error">{{ $message }}</p>
                    @endforeach
                @endforeach
            </div>

            <div class="field">
                <label for="coupon_code">Coupon code (optional)</label>
                <input type="text" name="coupon_code" id="coupon_code" value="{{ old('coupon_code') }}"
                    class="@error('coupon_code') invalid @enderror" placeholder="SAVE10">
                @error('coupon_code')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="estimate">
                <span>Estimated subtotal</span>
                <strong id="estimate">$0.00</strong>
            </div>
            <p class="hint">The final total is calculated by the server after applying the coupon.</p>

            <div class="form-actions">
                <button type="submit" class="btn">Place Order</button>
                <a href="{{ route('orders.index') }}" class="btn btn-back">Cancel</a>
            </div>
        </form>
    </div>

    <template id="itemTemplate">
        <div class="item-row">
            <select name="items[__INDEX__][product_id]" class="item-product" required>
                <option value="">Select a product</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price_now }}">
                        {{ $product->name }} — ${{ number_format($product->price_now, 2) }}
                    </option>
                @endforeach
            </select>
            <input type="number" name="items[__INDEX__][quantity]" value="1" min="1" class="item-qty" required>
            <button type="button" class="row-remove" aria-label="Remove">✕</button>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        (function() {
            const items = document.getElementById('items');
            const template = document.getElementById('itemTemplate').innerHTML;
            const estimate = document.getElementById('estimate');
            let index = {{ $nextIndex }};

            function recalc() {
                let sum = 0;

                items.querySelectorAll('.item-row').forEach(function(row) {
                    const option = row.querySelector('.item-product').selectedOptions[0];
                    const price = option ? parseFloat(option.dataset.price || 0) : 0;
                    const qty = parseInt(row.querySelector('.item-qty').value || 0, 10);

                    sum += price * qty;
                });

                estimate.textContent = '$' + sum.toFixed(2);
            }

            document.getElementById('addItem').addEventListener('click', function() {
                items.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', index++));
                recalc();
            });

            items.addEventListener('click', function(e) {
                if (!e.target.closest('.row-remove')) return;

                // لازم يضل سطر واحد على الأقل
                if (items.querySelectorAll('.item-row').length > 1) {
                    e.target.closest('.item-row').remove();
                    recalc();
                }
            });

            items.addEventListener('input', recalc);
            items.addEventListener('change', recalc);
            recalc();
        })();
    </script>
@endpush
