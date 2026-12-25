<?php

namespace App\Http\Requests;

use App\Enums\Insurance;
use App\Enums\PreferredPeriod;
use App\Enums\VisitType;
use App\Models\CabinetSetting;
use App\Rules\MoroccanPhone;
use App\Support\MoroccanPhone as MoroccanPhoneSupport;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('phone')) && filled($this->input('phone'))) {
            $this->merge([
                'phone' => MoroccanPhoneSupport::normalize($this->input('phone')),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', new MoroccanPhone],
            'email' => ['nullable', 'email', 'max:120'],
            'preferred_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'preferred_period' => ['required', Rule::enum(PreferredPeriod::class)],
            'visit_type' => ['required', Rule::enum(VisitType::class)],
            'insurance' => ['nullable', Rule::enum(Insurance::class)],
            'reason' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('preferred_date')) {
                    return;
                }

                $setting = CabinetSetting::current();

                if (! $setting->booking_enabled) {
                    $validator->errors()->add('preferred_date', __('messages.validation.booking_disabled'));

                    return;
                }

                if ($setting->isClosedOn((string) $this->input('preferred_date'))) {
                    $validator->errors()->add('preferred_date', __('messages.validation.closed_date'));
                }
            },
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
            'email' => __('messages.validation.email'),
            'max' => __('messages.validation.max'),
            'date_format' => __('messages.validation.date_format'),
            'date' => __('messages.validation.date'),
            'after_or_equal' => __('messages.validation.after_or_equal'),
            'enum' => __('messages.validation.enum'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => __('messages.fields.full_name'),
            'phone' => __('messages.fields.phone'),
            'email' => __('messages.fields.email'),
            'preferred_date' => __('messages.fields.preferred_date'),
            'preferred_period' => __('messages.fields.preferred_period'),
            'visit_type' => __('messages.fields.visit_type'),
            'insurance' => __('messages.fields.insurance'),
            'reason' => __('messages.fields.reason'),
        ];
    }
}
