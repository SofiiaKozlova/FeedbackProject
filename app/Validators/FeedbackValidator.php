<?php

namespace App\Validators;

class FeedbackValidator
{
    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Напишіть відгук.',
            'message.min' => 'Мінімум 5 символів.',
            'message.max' => 'Максимум 2000 символів.',
        ];
    }
}

