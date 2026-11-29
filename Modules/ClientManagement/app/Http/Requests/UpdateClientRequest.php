<?php

namespace Modules\ClientManagement\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation rules for editing an existing client.
 */
class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'             => ['required', 'integer', 'exists:clients,id'],
            'phone'          => ['required', 'string', 'max:30'],
            'address'        => ['required', 'string'],
            'project_budget' => ['required', 'numeric', 'min:0'],
        ];
    }
}