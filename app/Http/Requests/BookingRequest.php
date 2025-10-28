<?php

namespace App\Http\Requests;

use App\Rules\UniqueGuideBookingDateRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class BookingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'guide_id' => ['required', 'exists:guides,id'],
            'date' => [
                'required',
                'date_format:Y-m-d',
                new UniqueGuideBookingDateRule($this->guide_id),
            ],
            'tour_name' => ['required', 'min:5', 'max:254'],
            'hunter_name' => ['nullable', 'min:5', 'max:254'],
            'participants_count' => ['required', 'integer', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
