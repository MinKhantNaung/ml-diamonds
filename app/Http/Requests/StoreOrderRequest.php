<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('is_active', true),
            ],
            'game_user_id' => ['required', 'string', 'max:255'],
            'server_id' => ['required', 'string', 'max:255'],
            'screenshot' => ['required', 'file', 'image', 'max:5120', 'mimes:jpeg,jpg,png,webp'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_id.required' => __('Please choose a product pack.'),
            'screenshot.required' => __('Please upload a payment screenshot.'),
            'screenshot.image' => __('The screenshot must be an image (JPG, PNG, or WebP).'),
        ];
    }
}
