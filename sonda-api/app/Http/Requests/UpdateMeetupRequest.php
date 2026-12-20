<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMeetupRequest extends FormRequest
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
            'title' => ['sometimes', 'string', 'max:255'],
            'date_time' => ['sometimes', 'date'],
            'max_participants' => ['sometimes', 'integer', 'between:2,100'],
            'min_level' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', Rule::in(['abierta', 'completa', 'cancelada'])],
            'meeting_point' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'spot_id' => ['sometimes', 'integer', 'exists:spots,id'],
        ];
    }
}
