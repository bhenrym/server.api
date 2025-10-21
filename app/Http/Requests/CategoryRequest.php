<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        $categoryId = $this->route('category')?->id;

        $nameRules = ['required', 'string', 'max:255'];
        $slugRules = ['nullable', 'string', 'max:255'];

        // Unicidad: en create debe ser único, en update ignorar el propio id
        if ($isCreate) {
            $nameRules[] = 'unique:categories,name';
            $slugRules[] = 'unique:categories,slug';
        } else {
            $nameRules[] = Rule::unique('categories', 'name')->ignore($categoryId);
            $slugRules[] = Rule::unique('categories', 'slug')->ignore($categoryId);
        }

        return [
            'name' => $nameRules,
            'slug' => $slugRules,
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la categoría es obligatorio.',
            'name.unique' => 'Ya existe una categoría con ese nombre.',
        ];
    }
}
