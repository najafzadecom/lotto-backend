<?php

namespace App\Http\Requests\Auth;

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
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Ad tələb olunur.',
            'name.max' => 'Ad maksimum 255 simvol ola bilər.',
            'email.required' => 'E-poçt ünvanı tələb olunur.',
            'email.email' => 'Düzgün e-poçt ünvanı daxil edin.',
            'email.max' => 'E-poçt ünvanı maksimum 255 simvol ola bilər.',
            'email.unique' => 'Bu e-poçt ünvanı artıq istifadə olunur.',
            'password.required' => 'Şifrə tələb olunur.',
            'password.confirmed' => 'Şifrə təsdiqi uyğun gəlmir.',
        ];
    }
}
