<?php

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Enums\Insurance;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\CabinetSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['insurance'] ??= Insurance::None->value;
        $data['locale'] = app()->getLocale();

        try {
            $appointment = DB::transaction(function () use ($data): Appointment {
                $isTaken = Appointment::query()
                    ->whereDate('appointment_date', $data['appointment_date'])
                    ->where('appointment_time', $data['appointment_time'])
                    ->whereIn('status', [
                        AppointmentStatus::Pending->value,
                        AppointmentStatus::Accepted->value,
                    ])
                    ->lockForUpdate()
                    ->exists();

                if ($isTaken) {
                    throw ValidationException::withMessages([
                        'appointment_time' => __('messages.validation.slot_taken'),
                    ]);
                }

                return Appointment::create($data);
            });
        } catch (QueryException $exception) {
            if ($this->isActiveSlotUniqueViolation($exception)) {
                throw ValidationException::withMessages([
                    'appointment_time' => __('messages.validation.slot_taken'),
                ]);
            }

            throw $exception;
        }

        $request->session()->put('booked_appointment_id', $appointment->id);

        return to_route('appointments.confirmation')
            ->with('success', __('messages.booking_success'));
    }

    private function isActiveSlotUniqueViolation(QueryException $exception): bool
    {
        $message = $exception->getMessage();

        return str_contains($message, 'appointments_active_slot_unique')
            || (str_contains($message, 'appointment_date') && str_contains($message, 'appointment_time'));
    }

    public function confirmation(Request $request): View|RedirectResponse
    {
        $appointmentId = $request->session()->get('booked_appointment_id');

        $appointment = $appointmentId ? Appointment::query()->find($appointmentId) : null;

        if (! $appointment) {
            return to_route('home');
        }

        return view('appointments.confirmation', compact('appointment'));
    }

    public function slots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $date = $validated['date'];
        $setting = CabinetSetting::current();
        $timeSlots = $setting->timeSlotsFor($date);
        $closed = ! $setting->booking_enabled || $setting->isClosedOn($date) || $timeSlots === [];
        $booked = Appointment::bookedTimesFor($date);
        $timezone = config('app.timezone');
        $now = now($timezone);
        $isToday = $date === $now->toDateString();
        $isPast = $date < $now->toDateString();

        $slots = array_map(function (string $time) use ($closed, $isPast, $isToday, $booked, $date, $now, $timezone): array {
            $isPastSlot = $isToday && Carbon::parse($date.' '.$time, $timezone)->lte($now);

            return [
                'time' => $time,
                'available' => ! $closed && ! $isPast && ! $isPastSlot && ! in_array($time, $booked, true),
            ];
        }, $timeSlots);

        return response()->json([
            'date' => $date,
            'closed' => $closed,
            'past' => $isPast,
            'slots' => $slots,
        ]);
    }
}
