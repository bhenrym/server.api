<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        $productId = $this->route('product')?->id;

        $skuRule = ['nullable', 'string', 'max:255'];
        if ($isCreate) {
            $skuRule[] = 'unique:products,sku';
        } else {
            $skuRule[] = Rule::unique('products', 'sku')->ignore($productId);
        }

        // Base rules
        $rules = [
            'category_id' => $isCreate ? 'required|exists:categories,id' : 'sometimes|required|exists:categories,id',
            'name' => $isCreate ? 'required|string|max:255' : 'sometimes|required|string|max:255',
            'sku' => $skuRule,
            'price' => $isCreate ? 'required|numeric|min:0' : 'sometimes|required|numeric|min:0',

            // nested optional detail
            'detail' => 'sometimes|array',
            'detail.description' => 'nullable|string',
            'detail.stock' => 'nullable|integer|min:0',
            'detail.meta' => 'nullable|array',
        ];

        return $rules;
    }

    public function prepareForValidation(): void
    {
        // Si viene price como string con coma decimal, convertir a punto (ejemplo local)
        // if ($this->has('price') && is_string($this->price)) {
        //     $this->merge(['price' => str_replace(',', '.', $this->price)]);
        // }
    }
}
