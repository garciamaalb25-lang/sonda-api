<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMeetupRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'date_time' => ['required', 'date', 'after:now'],
            'max_participants' => ['required', 'integer', 'between:2,100'],
            'min_level' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['abierta', 'completa', 'cancelada'])],
            'meeting_point' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'spot_id' => ['required', 'integer', 'exists:spots,id'],
        ];
    }
}
