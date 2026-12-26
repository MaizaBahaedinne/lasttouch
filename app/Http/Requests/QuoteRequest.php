<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuoteRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^\+?[\d\s().-]{7,25}$/'],
            'service' => ['nullable', Rule::in(config('company.services'))],
            'area' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:3000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('site.form.required'),
            'phone.regex' => __('site.form.bad_phone'),
            'photos.max' => __('site.form.bad_photos'),
            'photos.*.uploaded' => __('site.form.bad_photos'),
            'photos.*.file' => __('site.form.bad_photos'),
            'photos.*.mimes' => __('site.form.bad_photos'),
            'photos.*.max' => __('site.form.bad_photos'),
            'max' => __('site.form.too_long'),
            'in' => __('site.form.required'),
        ];
    }

    /** Les chiffres arabes (٠-٩) sont acceptes puis enregistres en chiffres latins. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->phone)) {
            $this->merge(['phone' => trim(str_replace(mb_str_split('٠١٢٣٤٥٦٧٨٩'), range(0, 9), $this->phone))]);
        }
    }

    protected function getRedirectUrl(): string
    {
        return route('contact').'#quote';
    }
}
