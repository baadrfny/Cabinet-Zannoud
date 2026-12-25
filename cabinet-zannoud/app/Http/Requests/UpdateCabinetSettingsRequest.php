<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCabinetSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'closed_dates' => array_values(array_filter(
                (array) $this->input('closed_dates', []),
                fn (mixed $date): bool => filled($date),
            )),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'booking_enabled' => ['required', 'boolean'],
            'hours' => ['required', 'array'],
            'hours.*.open' => ['nullable', 'date_format:H:i'],
            'hours.*.close' => ['nullable', 'date_format:H:i'],
            'closed_dates' => ['nullable', 'array', 'max:60'],
            'closed_dates.*' => ['nullable', 'date_format:Y-m-d', 'distinct'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                foreach (config('cabinet.days') as $day) {
                    $open = $this->input("hours.{$day}.open");
                    $close = $this->input("hours.{$day}.close");

                    $hasOpen = filled($open);
                    $hasClose = filled($close);

                    if ($hasOpen !== $hasClose) {
                        $validator->errors()->add("hours.{$day}.open", __('messages.validation.hours_incomplete'));

                        continue;
                    }

                    if ($hasOpen && $hasClose && $close <= $open) {
                        $validator->errors()->add("hours.{$day}.close", __('messages.validation.hours_order'));
                    }
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = [];

        foreach (config('cabinet.days') as $day) {
            $attributes["hours.{$day}.open"] = __('messages.contact.days.'.$day);
            $attributes["hours.{$day}.close"] = __('messages.contact.days.'.$day);
        }

        return $attributes;
    }
}
