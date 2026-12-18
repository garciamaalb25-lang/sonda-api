<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLicenseRequest extends FormRequest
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
            'number' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'expiration_date' => ['required', 'date', 'after:issue_date'],
            'valid' => ['required', 'boolean'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
