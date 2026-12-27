<?php

namespace App\Http\Requests;

use App\Rules\MoroccanPhone;
use App\Support\MoroccanPhone as MoroccanPhoneSupport;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TrackAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        if (is_string($this->input('tracking_code'))) {
            $data['tracking_code'] = strtoupper(trim($this->input('tracking_code')));
        }

        if (is_string($this->input('phone')) && filled($this->input('phone'))) {
            $data['phone'] = MoroccanPhoneSupport::normalize($this->input('phone'));
        }

        if ($data !== []) {
            $this->merge($data);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tracking_code' => ['required', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:20', new MoroccanPhone],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => __('messages.validation.required'),
            'string' => __('messages.validation.string'),
            'max' => __('messages.validation.max'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tracking_code' => __('messages.fields.tracking_code'),
            'phone' => __('messages.fields.phone'),
        ];
    }
}
