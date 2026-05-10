<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ProfanityCheck;

class CommentRequest extends FormRequest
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
            'url' => ['required_without:parent_id', 'string', 'url'],
            'content' => ['required', 'string', new ProfanityCheck()],
            'category_id' => ['required_without:parent_id', 'exists:categories,id'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
            'element_selector' => ['nullable', 'string'],
            'commented_text_snippet' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048']
        ];
    }
}
