<?php

namespace App\Http\Requests;

use App\Enum\PositionEnum;
use App\Rules\SyrianNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreJobRequest extends FormRequest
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
            'name' => trim(
                ($this->first_name ?? '') . ' ' . ($this->last_name ?? '')
            ),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->where(function ($query) {
                        $query->where('status', 'pending');
                    }),
                //SELECT COUNT(*)
                // FROM users
                // WHERE email = 'nour@gmail.com'
                // AND status = 'pending'; 
                //اذا كان pending اعتبرو مكرر
            ],
            'phone' => ['required', 'string', 'max:15', new SyrianNumber],
            'password' => [
                'required',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(), //للتهكير ؟ 
            ],
            'birth_date' => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
            ],
            'position' => ['required', Rule::enum(PositionEnum::class)],
            'has_experience' => ['required', 'boolean'],
            'experience_years' => [
                Rule::requiredIf(fn() => $this->boolean('has_experience')), //question
                'nullable',
                'integer',
                'between:1,20',
            ],
            'skills'   => ['required', 'array', 'min:2'],
            'skills.*' => ['required', 'string', 'max:50', 'distinct'],
        ];
    }
}
