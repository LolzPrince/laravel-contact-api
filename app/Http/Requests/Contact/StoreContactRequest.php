<?php

namespace App\Http\Requests\Contact;

use App\Http\Requests\BaseRequest;

class StoreContactRequest extends BaseRequest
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
            'name' => 'required|string',
            'email' => 'required|email|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:contacts',
            'phone' => 'regex:/^[0-9]{10}$/',
            'message' => 'string',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Имя обязательно',
            'email.required' => 'Электронная почта обязательна',
            'email.email' => 'Электронная почта недействительна',
            'email.regex' => 'Электронная почта недействительна',
            'email.unique' => 'Электронная почта занята',
            'phone.regex' => 'Номер телефона недействителен',
            'message.string' => 'Сообщение недействительно',
        ];
    }
}
