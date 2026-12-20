<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSeaReportRequest extends FormRequest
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
            'date' => ['sometimes', 'date'],
            'visibility' => ['sometimes', 'numeric', 'between:0,999.99'],
            'water_temperature' => ['sometimes', 'numeric', 'between:-5,50'],
            'wind_direction' => ['sometimes', 'string', 'max:255'],
            'wave_height' => ['sometimes', 'numeric', 'between:0,99.99'],
            'comment' => ['nullable', 'string'],
            'zone_id' => ['sometimes', 'integer', 'exists:zones,id'],
            'spot_id' => ['sometimes', 'integer', 'exists:spots,id'],
        ];
    }
}
