<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmergencyReportRequest extends FormRequest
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
            'household_id' => ['required', 'exists:household,id'],
            'beneficiary_id' => ['required', 'exists:beneficiary,id'],
            'reported_by' => ['required', 'string'],
            'category' => ['required', 'string'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'text'],
            'priority' => ['required', 'string'],
            'status' => ['required'],
            'province' => ['required', 'string'],
            'territory' => ['required', 'string'],
            'locality' => ['required', 'string'],
            'location_source' => ['required', 'string'],
            'location_shared_at' => ['required', 'date'],
            'reported_at' => ['required', 'date'],
        ];
    }
}
