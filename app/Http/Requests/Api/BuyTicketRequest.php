<?php

namespace App\Http\Requests\Api;

use App\Models\Draw;
use Illuminate\Foundation\Http\FormRequest;

class BuyTicketRequest extends FormRequest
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
            'draw_id' => 'required|exists:draws,id',
            'selected_numbers' => 'required|array',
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
            'draw_id.required' => 'Çəkiliş ID-si tələb olunur.',
            'draw_id.exists' => 'Seçilmiş çəkiliş mövcud deyil.',
            'selected_numbers.required' => 'Seçilmiş nömrələr tələb olunur.',
            'selected_numbers.array' => 'Seçilmiş nömrələr array formatında olmalıdır.',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $draw = Draw::find($this->draw_id);
            
            if ($draw && !$draw->isOpen()) {
                $validator->errors()->add('draw_id', 'Çəkiliş artıq bağlanıb və ya aktiv deyil.');
                return;
            }
            
            if ($draw && count($this->selected_numbers) != $draw->numbers_to_select) {
                $validator->errors()->add(
                    'selected_numbers', 
                    $draw->numbers_to_select . ' nömrə seçilməlidir.'
                );
                return;
            }
            
            if ($draw) {
                foreach ($this->selected_numbers as $number) {
                    if (!is_numeric($number) || $number < 1 || $number > $draw->max_numbers) {
                        $validator->errors()->add(
                            'selected_numbers', 
                            'Seçilən nömrələr 1-dən ' . $draw->max_numbers . '-ə qədər olmalıdır.'
                        );
                        return;
                    }
                }
            }
            
            $user = $this->user();
            if ($draw && $user->balance < $draw->ticket_price) {
                $validator->errors()->add('balance', 'Kifayət qədər balansınız yoxdur.');
            }
        });
    }
}
