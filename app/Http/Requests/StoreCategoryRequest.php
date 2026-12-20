<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            // 'cv'         => ['required', 'file', 'mimes:pdf,docx', 'max:2048'],
            // 'github_url' => ['nullable', 'url', 'regex:#^https?://(www\.)?github\.com/[A-Za-z0-9_.-]+/?$#i'],
        ];
    }

    // public function messages(): array
    // {
    //     return [
    //         'cv.required'        => 'CV is required.',
    //         'cv.file'            => 'CV must be a file.',
    //         'cv.mimes'           => 'CV must be a PDF,or DOCX file.',
    //         'cv.max'             => 'CV must not be larger than 2 MB.',
    //         'github_url.url'     => 'Please enter a valid GitHub URL.',
    //         'github_url.regex'   => 'The URL must be a GitHub profile link.',
    //     ];
    // }
}
