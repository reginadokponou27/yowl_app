<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
        $minAgeDate = now()->subYears(35)->toDateString(); // the date 35 years ago
        $maxAgeDate = now()->subYears(13)->toDateString();
        return [
            'pseudo' => ['required', 'string', 'between:3,30', 'unique:users'],
            'firstname' => ['required', 'string', 'between:3,20'],
            'lastname' => ['required', 'string', 'between:3,20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['string', 'max:10'],
            'birth_date' => ['required', 'date', 'after_or_equal:' . $minAgeDate, 'before_or_equal:' . $maxAgeDate],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()->letters(), 'confirmed']
        ];
    }

    public function messages(): array
    {
        return [
            'pseudo.required' => 'The pseudo is required',
            'pseudo.string' => 'Pseudo must be a string',
            'pseudo.between' => 'Pseudo must have at least 3 characters',
            'firstname.required' => 'Firstname is required',
            'firstname.string' => 'Firstname must be a string',
            'firstname.between' => 'Firstname must be between 3 and 20 characters',
            'lastname.required' => 'Lastname is required',
            'lastname.string' => 'Lastname must be a string',
            'lastname.between' => 'Lastname must be between 3 and 20 characters',
            'email.required' => 'Email is required',
            'email.string' => 'Email must be a string',
            'email.email' => 'Invalid email',
            'email.max' => 'Email can not exceed 255 characters',
            'phone.max' => 'Phone can not exceed 10 characters',
            'phone.string' => 'Phone must be a string',
            'birth_date.required' => 'Birth date is required',
            'birth_date.after_or_equal' => 'You must be 35 years old or younger',
            'birth_date.before_or_equal' => 'You must be at least 13 years old.',
            'password.required' => 'Password is required',
        ];
    }
}
