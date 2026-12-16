<?php

namespace App\Http\Requests;

use App\Rules\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PropertyRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'phone' => ['required', new PhoneNumber()],
            'email' => ['nullable', 'email:rfc,dns'],
            'request_type' => ['nullable', Rule::in(['For Sale', 'For Rent'])],
            'property_type' => ['nullable', Rule::in(['House', 'Land', 'Apartment'])],
            'urgent' => ['nullable'],
            'location' => ['nullable', 'string'],
            'city' => ['required', Rule::in(['Kathmandu', 'Lalitpur', 'Bhaktapur'])],
            'price' => ['nullable', 'integer'],
            'car_parking_space' => ['nullable'],
            'no_of_bedrooms' => ['nullable'],
            'property_size' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
        ];
    }
}
