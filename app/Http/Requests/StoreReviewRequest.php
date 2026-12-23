<?php

namespace App\Http\Requests;

use App\Enum\ReviewableTypeEnum;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Override;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->user()->id,
        ]);
        $product = $this->route('product');

        if ($product instanceof Product) {
            $this->merge([
                'reviewable_id'   => $product->id,
                'reviewable_type' => 'product',
            ]);
        }

        $order = $this->route('order');

        if ($order instanceof Order) {
            $this->merge([
                'reviewable_id'   => $order->id,
                'reviewable_type' => 'order',
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reviewable_id' => [
                'required',
                'integer',
                Rule::exists(
                    $this->reviewable_type === 'product' ? 'products' : 'orders',
                    'id'
                ),
            ],
            'reviewable_type' => ['sometimes', 'string', Rule::enum(ReviewableTypeEnum::class)],
            'rating' => 'required|integer|between:1,5',
            'title' => 'required|string|max:255',
            'comment' => 'required|string',
            'user_id' => 'required|exists:users,id'
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {

                $model = match ($this->reviewable_type) {
                    'product' => Product::find($this->reviewable_id),
                    'order' => Order::find($this->reviewable_id),
                    default => null,
                };

                if ($model && $model->reviews()
                    ->where('user_id', Auth::id())
                    ->exists()
                ) {

                    $validator->errors()->add(
                        'review',
                        'You already reviewed this.'
                    );
                }
            }
        ];
    }
}
