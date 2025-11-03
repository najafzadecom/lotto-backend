<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DrawUpdateRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'prize' => 'sometimes|numeric|min:0',
            'ticket_price' => 'sometimes|numeric|min:0',
            'end_time' => 'sometimes|date|after:now',
            'is_active' => 'sometimes|boolean',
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
            'name.max' => 'Çəkiliş adı maksimum 255 simvol ola bilər.',
            'prize.numeric' => 'Mükafat məbləği rəqəm olmalıdır.',
            'prize.min' => 'Mükafat məbləği minimum 0 olmalıdır.',
            'ticket_price.numeric' => 'Bilet qiyməti rəqəm olmalıdır.',
            'ticket_price.min' => 'Bilet qiyməti minimum 0 olmalıdır.',
            'end_time.date' => 'Bitmə vaxtı düzgün tarix formatında olmalıdır.',
            'end_time.after' => 'Bitmə vaxtı indiki vaxtdan sonra olmalıdır.',
            'is_active.boolean' => 'Aktivlik statusu doğru və ya yanlış olmalıdır.',
        ];
    }
}
