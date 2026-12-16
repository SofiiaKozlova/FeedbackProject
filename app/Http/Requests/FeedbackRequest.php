<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Validators\FeedbackValidator;

class FeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if (!$this->isMethod('POST')) {
            return [];
        }

        return app(FeedbackValidator::class)->rules();
    }

    public function messages(): array
    {
        return app(FeedbackValidator::class)->messages();
    }
}
