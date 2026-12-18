<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreForecastRequest extends FormRequest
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
            'date' => ['required', 'date'],
            'visibility' => ['required', 'numeric', 'between:0,999.99'],
            'visibility_level' => ['required', 'string', 'max:255'],
            'water_temperature' => ['required', 'numeric', 'between:-5,50'],
            'air_temperature' => ['required', 'numeric', 'between:-30,60'],
            'wind_speed' => ['required', 'numeric', 'between:0,999.99'],
            'wind_direction' => ['required', 'string', 'max:255'],
            'wave_height' => ['required', 'numeric', 'between:0,99.99'],
            'suitable' => ['required', 'boolean'],
            'zone_id' => ['required', 'integer', 'exists:zones,id'],
        ];
    }
}
