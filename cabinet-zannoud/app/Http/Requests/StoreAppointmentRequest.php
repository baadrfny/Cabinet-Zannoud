<?php

namespace App\Http\Requests;

use App\Enums\AppointmentStatus;
use App\Enums\Insurance;
use App\Enums\VisitType;
use App\Models\Appointment;
use App\Models\CabinetSetting;
use App\Rules\MoroccanPhone;
use App\Support\MoroccanPhone as MoroccanPhoneSupport;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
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
            'appointment_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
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
                if ($validator->errors()->has('appointment_date') || $validator->errors()->has('appointment_time')) {
                    return;
                }

                $setting = CabinetSetting::current();

                if (! $setting->booking_enabled) {
                    $validator->errors()->add('appointment_date', __('messages.validation.booking_disabled'));

                    return;
                }

                $date = (string) $this->input('appointment_date');
                $time = (string) $this->input('appointment_time');

                if ($setting->isClosedOn($date)) {
                    $validator->errors()->add('appointment_date', __('messages.validation.closed_date'));

                    return;
                }

                $slots = $setting->timeSlotsFor($date);

                if ($slots === []) {
                    $validator->errors()->add('appointment_date', __('messages.validation.closed_date'));

                    return;
                }

                if (! in_array($time, $slots, true)) {
                    $validator->errors()->add('appointment_time', __('messages.validation.invalid_slot'));

                    return;
                }

                $timezone = config('app.timezone');

                if ($date === now($timezone)->toDateString() && Carbon::parse($date.' '.$time, $timezone)->lte(now($timezone))) {
                    $validator->errors()->add('appointment_time', __('messages.validation.slot_past'));

                    return;
                }

                $isTaken = Appointment::query()
                    ->whereDate('appointment_date', $date)
                    ->whereIn('status', [
                        AppointmentStatus::Pending->value,
                        AppointmentStatus::Accepted->value,
                    ])
                    ->get()
                    ->contains(fn (Appointment $appointment): bool => $appointment->appointment_time === $time);

                if ($isTaken) {
                    $validator->errors()->add('appointment_time', __('messages.validation.slot_taken'));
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
            'appointment_time.date_format' => __('messages.validation.time_format'),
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
            'appointment_date' => __('messages.fields.appointment_date'),
            'appointment_time' => __('messages.fields.appointment_time'),
            'visit_type' => __('messages.fields.visit_type'),
            'insurance' => __('messages.fields.insurance'),
            'reason' => __('messages.fields.reason'),
        ];
    }
}
