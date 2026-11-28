<?php

namespace App\Validators;

class FeedbackValidator
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введіть ваше ім’я.',
            'email.required' => 'Введіть email.',
            'email.email' => 'Некоректний email.',
            'message.required' => 'Напишіть відгук.',
            'message.min' => 'Мінімум 5 символів.',
        ];
    }
}
