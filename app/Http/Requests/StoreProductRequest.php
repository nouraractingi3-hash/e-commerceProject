<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'quantity'    => ['required', 'integer', 'min:0'],
            'price_now' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'thumbnail'   => ['required', 'image', 'mimes:jpg,png,webp', 'max:2048'],
            'gallery'     => ['nullable', 'array', 'max:5'],
            'gallery.*'   => ['image', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'thumbnail.required' => 'الصورة الرئيسية مطلوبة.',
            'gallery.max'        => 'الحد الأقصى 5 صور بالمعرض.',
            'gallery.*.image'    => 'كل ملف بالمعرض لازم يكون صورة.',
            'gallery.*.mimes'    => 'الصيغ المسموحة: jpg, png, webp.',
            'gallery.*.max'      => 'حجم الصورة لازم يكون أقل من 2MB.',
        ];
    }
}
