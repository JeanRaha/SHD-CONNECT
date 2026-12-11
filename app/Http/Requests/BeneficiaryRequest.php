<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BeneficiaryRequest extends FormRequest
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
            'household_id' => 'required',
            'user_id' => 'required',
            'first_name'=> 'required|string|max:255',
            'last_name' => 'required|max:255',
            'date_of_birth' => ['required','date'],
            'gender' => ['required', 'string'],
            'relationship_to_head' => ['required','string'],
            'has_disability' => ['required', 'boolean'],
            'vulnerability_notes' => ['nullable','string'],
            'status' => ['required'],
            'consent_recorded_at' => ['required','date'],
            'registered_by' => ['required']
            
        ];
    }
}