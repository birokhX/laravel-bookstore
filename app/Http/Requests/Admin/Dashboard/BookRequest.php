<?php

namespace App\Http\Requests\Admin\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
            'title' => ['required', 'min:2', 'max:255', 'string'],
            'author' => ['required', 'min:2', 'max:255', 'string'],
            'isbn' => ['required', 'min:5', 'max:255', 'string'],
            'price' => ['required', 'max:255', 'numberic'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'min:10', 'string'],
            'picture' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:3072']
        ];
    }
}
