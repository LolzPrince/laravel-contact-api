<?php

namespace App\Http\Requests\Contact;

use App\Http\Requests\BaseRequest;

class UpdateContactRequest extends BaseRequest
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
            'name' => 'string',
            'email' => 'email|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:contacts',
            'phone' => 'regex:/^[0-9]{10}$/',
            'message' => 'string',
        ];
    }
    public function messages(): array
    {
        return [
            'name.string' => 'Имя должно быть строкой',
            'email.email' => 'Электронная почта недействительна',
            'email.regex' => 'Электронная почта недействительна',
            'email.unique' => 'Электронная почта уже используется',
            'phone.regex' => 'Номер телефона недействителен',
            'message.string' => 'Сообщение должно быть строкой',
        ];
    }
}
