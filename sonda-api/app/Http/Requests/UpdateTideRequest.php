<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTideRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['sometimes', 'string', 'max:255'],
            'time' => ['sometimes', 'date_format:H:i'],
            'height' => ['sometimes', 'numeric', 'between:0,99.99'],
            'forecast_id' => ['sometimes', 'integer', 'exists:forecasts,id'],
        ];
    }
}
