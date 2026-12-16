<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:subscribers,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Введите email адрес.',
            'email.email' => 'Некорректный формат email.',
            'email.unique' => 'Этот email уже подписан на рассылку.',
        ];
    }
}
