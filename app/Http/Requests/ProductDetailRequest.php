<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductDetailRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        $rules = [
            'description' => 'nullable|string',
            'stock' => $isCreate ? 'required|integer|min:0' : 'sometimes|required|integer|min:0',
            'meta' => 'nullable|array',
        ];

        if ($isCreate) {
            $rules['product_id'] = 'required|exists:products,id';
        } else {
            // On update product_id is not expected to change
        }

        return $rules;
    }
}
