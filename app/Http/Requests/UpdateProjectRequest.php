<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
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
            'title' => 'required|min:4|unique:projects,title|max:255',
            'cost' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png',
            'image3' => 'nullable|image|mimes:jpg,jpeg,png',
            'image4' => 'nullable|image|mimes:jpg,jpeg,png',
        ];
    }
}
