<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
        $userId = $this->user()->id;
        return [
            'pseudo' => ['sometimes', 'string', 'between:3,30', 'unique:users,pseudo,' . $userId],
            'firstname' => ['sometimes', 'string', 'between:3,20'],
            'lastname' => ['sometimes', 'string', 'between:3,20'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' .$userId],
        ];
    }
}
