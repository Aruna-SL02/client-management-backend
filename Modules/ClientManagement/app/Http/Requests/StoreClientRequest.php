<?php

namespace Modules\ClientManagement\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation rules for adding a new client.
 */
class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', 'unique:clients,email'],
            'phone'          => ['required', 'string', 'max:30'],
            'company'        => ['required', 'string', 'max:255'],
            'employee_count' => ['nullable', 'integer', 'min:0'],
            'address'        => ['required', 'string'],
            'project_budget' => ['required', 'numeric', 'min:0'],
        ];
    }
}