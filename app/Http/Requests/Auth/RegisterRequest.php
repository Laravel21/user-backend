<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Must be true   
    }

   public function rules(): array
{
    return [
             'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|max:255|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required|string|min:6',
    ];
    }

    public function message():array{
         return [
            'name.required'     => 'Name is required',
            'email.required'    => 'Email is required',
            'email.unique'      => 'Email already exists',
            'password.required' => 'Password is required',
            'password.confirmed'=> 'Passwords do not match',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     */
   
}