<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSpotRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'bottom_type' => ['required', 'string', 'max:255'],
            'min_depth' => ['required', 'numeric', 'between:0,999.99'],
            'max_depth' => ['required', 'numeric', 'between:0,999.99', 'gte:min_depth'],
            'legal_status' => ['required', 'string', 'max:255'],
            'validated' => ['sometimes', 'boolean'],
            'access_type' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'species' => ['nullable', 'string'],
            'zone_id' => ['required', 'integer', 'exists:zones,id'],
        ];
    }
}
