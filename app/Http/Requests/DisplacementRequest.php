<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DisplacementRequest extends FormRequest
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
            'origin_province' => ['required', 'string'],
            'origin_territory' => ['required', 'string'],
            'origin_locality' => ['required', 'string'],
            'destination_province' => ['required', 'string'],
            'destination_territory' => ['required', 'string'],
            'destination_locality' => ['required', 'string'],
            'displacement_date' => ['required', 'date'],
            'people_affected' => ['required', 'int'],
            'status' => ['required', 'string', 'max:255'],
            'priority_needs' => ['required', 'string'],
            'reason' => ['required', 'string'],
            'reported_by' => ['required'],
        ];
    }
}
