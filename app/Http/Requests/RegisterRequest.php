<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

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
        // 30403051100532
        return [
            'user.fname' => 'required|string|max:255|regex:/^[A-Za-z]+$/|min:3',
            'user.lname' => 'required|string|max:255|regex:/^[A-Za-z]+$/|min:3',
            'user.email' => 'required|email|max:255|unique:users,email',
            'user.national_id' => [
                'nullable',
                'digits:14',
                'unique:users,national_id',
                function ($attribute, $value, $fail) {
                    $c = substr($value, 0, 1);
                    if ($c == '2') {
                        $year = '19' . substr($value, 1, 2);
                    } elseif ($c == '3') {
                        $year = '20' . substr($value, 1, 2);
                    } else {
                        $fail('Invalid National ID.');
                        return;
                    }
                    $month = substr($value, 3, 2);
                    $day = substr($value, 5, 2);
                    $birthddate = Carbon::createFromDate($year, $month, $day);
                    if($birthddate->isFuture() || $birthddate->year <= now()->year - 100 ){ 
                        $fail('Invalid National ID.');
                    }
                },
            ],
            'user.phone' => [
            'required',
            'unique:users,phone',
            'string',
            'size:11',
                function ($attribute, $value, $fail) {
                    if (!(str_starts_with($value, '010') || str_starts_with($value, '012')|| str_starts_with($value, '011')||str_starts_with($value, '015') )) {
                        $fail('invalid number.');
                    }
                },],


            'user.password' => 'required|string|min:8|max:20|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,20}$/|confirmed',
            'user.password_confirmation' => 'required|same:user.password',
        ];

    }
    public function messages(): array
    {
        return [
            'user.fname' => 'Invalid Name only charachters [A-Za-z]',    
            'user.lname' => 'Invalid Name only charachters [A-Za-z]',    
            'user.email' => 'Invalid Email', 
            'user.email.unique' => 'Email is exits',
            'user.phone' => 'Invalid Phone', 
            'user.password.required' => 'Password is required.',
            'user.password.regex' => 'Password must be 8-20 characters and include at least one uppercase letter, one lowercase letter, one number, and one special character.',
    
            'user.password_confirmed' => 'The password and confirm password do not match.',
        ];  
    }

}
