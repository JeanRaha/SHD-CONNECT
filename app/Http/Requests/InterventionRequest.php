<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InterventionRequest extends FormRequest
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
            'emergency_report_id' => ['required', 'exists:emergencyReport,id'],
            'assigned_to' => ['required', 'exists:assignedAgent,id'],
            'type' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'text'],
            'resources_provided' => ['nullable'],
            'status' => ['default'],
            'people_assisted' => ['default'],
            'started_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date'],
            'outcome' => ['nullable'],
        ];
    }
}
