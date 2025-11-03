<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DrawStoreRequest extends FormRequest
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
            'prize' => 'required|numeric|min:0',
            'ticket_price' => 'required|numeric|min:0',
            'end_time' => 'required|date|after:now',
            'max_numbers' => 'required|integer|min:10',
            'numbers_to_select' => 'required|integer|min:1|max:10',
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
            'name.required' => 'Çəkiliş adı tələb olunur.',
            'name.max' => 'Çəkiliş adı maksimum 255 simvol ola bilər.',
            'prize.required' => 'Mükafat məbləği tələb olunur.',
            'prize.numeric' => 'Mükafat məbləği rəqəm olmalıdır.',
            'prize.min' => 'Mükafat məbləği minimum 0 olmalıdır.',
            'ticket_price.required' => 'Bilet qiyməti tələb olunur.',
            'ticket_price.numeric' => 'Bilet qiyməti rəqəm olmalıdır.',
            'ticket_price.min' => 'Bilet qiyməti minimum 0 olmalıdır.',
            'end_time.required' => 'Bitmə vaxtı tələb olunur.',
            'end_time.date' => 'Bitmə vaxtı düzgün tarix formatında olmalıdır.',
            'end_time.after' => 'Bitmə vaxtı indiki vaxtdan sonra olmalıdır.',
            'max_numbers.required' => 'Maksimum nömrə sayı tələb olunur.',
            'max_numbers.integer' => 'Maksimum nömrə sayı tam ədəd olmalıdır.',
            'max_numbers.min' => 'Maksimum nömrə sayı ən azı 10 olmalıdır.',
            'numbers_to_select.required' => 'Seçiləcək nömrə sayı tələb olunur.',
            'numbers_to_select.integer' => 'Seçiləcək nömrə sayı tam ədəd olmalıdır.',
            'numbers_to_select.min' => 'Seçiləcək nömrə sayı ən azı 1 olmalıdır.',
            'numbers_to_select.max' => 'Seçiləcək nömrə sayı maksimum 10 ola bilər.',
        ];
    }
}
