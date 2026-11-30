<?php

namespace App\Http\Requests;

use App\Enum\PositionEnum;
use App\Rules\SyrianNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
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
            'has_experience' => $this->boolean('has_experience'),
            'skills' => collect($this->input('skills', []))
                ->map(fn($skill) => is_string($skill) ? trim($skill) : $skill)
                ->filter(fn($skill) => $skill !== '')
                ->values()
                ->all(),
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
                    ->uncompromised(),
            ],
            'birth_date' => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
            ],
            'position' => ['required', Rule::enum(PositionEnum::class)],
            'has_experience' => ['required', 'boolean'],
            'experience_years' => [
                Rule::requiredIf(fn() => $this->boolean('has_experience')),
                'nullable',
                'integer',
                'between:1,20',
            ],
            'skills'   => ['required', 'array', 'min:2'],
            'skills.*' => ['required', 'string', 'max:50', 'distinct:ignore_case'],
        ];
    }

    public function messages(): array
    {
        return [
            // Skills
            'skills.required'   => 'Skills are required.',
            'skills.array'      => 'Skills must be an array.',
            'skills.min'        => 'Please select at least two skills.',
            'skills.*.string'   => 'Each skill must be a valid text value.',
            'skills.*.distinct' => 'You cannot select the same skill twice.',

            // Birth date
            'birth_date.required'         => 'Birth date is required.',
            'birth_date.date'             => 'Please enter a valid birth date.',
            'birth_date.before_or_equal'  => 'You must be at least 18 years old.',

            // Password
            'password.required'  => 'Password is required.',
            'password.min'       => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.mixed'     => 'Password must contain both uppercase and lowercase letters.',
            'password.symbols'   => 'Password must contain at least one symbol (e.g. @, #, !).',
        ];
    }
}
