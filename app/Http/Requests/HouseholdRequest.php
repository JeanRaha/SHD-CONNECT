<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class HouseholdRequest extends FormRequest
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
            'reference' => ['required', 'string'],
            'responsible_name' => ['required', 'string'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string'],
            'province' => ['required', 'string'],
            'territory' => ['nullable', 'string'],
            'locality' => ['required', 'string'],
            'current_locality' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric', 'min:0'],
            'longitude' => ['nullable', 'numeric', 'min:0'],
            'location_source' => ['nullable', 'string'],
            'location_updated_at' => ['nullable', 'date'],
            'registration_method' => ['default', 'string'],
            'status' => ['default:active', 'string'],
            'created_by' => ['nullable'],
        ];
    }
}
