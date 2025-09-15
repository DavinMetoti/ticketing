<?php

namespace App\Http\Requests\Features\Stage;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255|unique:stages,name,' . $this->route('id'),
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Stage name is required.',
            'name.string' => 'Stage name must be a string.',
            'name.max' => 'Stage name must not exceed 255 characters.',
            'name.unique' => 'Stage name already exists.',
        ];
    }
}
