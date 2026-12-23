<?php

namespace App\Http\Requests;

use App\Enum\ReviewableTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return Gate::authorize('update' , $this->route('review'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reviewable_id' => 'sometimes|integer|exists:reviews,id',
            'reviewable_type' => ['sometimes', 'string', Rule::enum(ReviewableTypeEnum::class)],
            'rating' => 'sometimes|integer|between:1,5',
            'title' => 'sometimes|string|max:255',
            'comment' => 'sometimes|string',
            'user_id' => 'sometimes|exists:users,id'
        ];
    }
}
