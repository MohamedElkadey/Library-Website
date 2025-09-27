<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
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
            'user.email' => 'email|required|max:255|exists:users,email',
            'user.password' => 'required|string|min:8|max:20|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,20}$/',
        ];
    }
    public function messages(): array   {
        return [
            'user.email.required' => 'Email is required.',
            'user.email.email' => 'Please enter a valid email address.',
            'user.email.exists' => 'This email is not registered.',
            'user.password.required' => 'Password is required.',
            'user.password.min' => 'Password must be at least 8 characters.',
            'user.password.max' => 'Password must not exceed 20 characters.',
        ];
    }
}
