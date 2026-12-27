<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Support\MoroccanPhone;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminAppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());

        $query = Appointment::query()->latest();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%");

                if ($this->isPhoneSearch($search)) {
                    $nationalDigits = MoroccanPhone::nationalDigits($search);

                    if ($nationalDigits !== '') {
                        $digitsColumn = "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', ''), '.', ''), '(', ''), ')', '')";
                        $nationalColumn = "(CASE
                            WHEN {$digitsColumn} LIKE '00212%' THEN SUBSTR({$digitsColumn}, 6)
                            WHEN {$digitsColumn} LIKE '212%' THEN SUBSTR({$digitsColumn}, 4)
                            WHEN {$digitsColumn} LIKE '0%' THEN SUBSTR({$digitsColumn}, 2)
                            ELSE {$digitsColumn}
                        END)";

                        $query->orWhereRaw("{$nationalColumn} LIKE ?", ['%'.$nationalDigits.'%']);
                    }
                }
            });
        }

        $appends = $search !== '' ? ['search' => $search] : [];

        $pendingAppointments = (clone $query)
            ->where('status', AppointmentStatus::Pending->value)
            ->paginate(10, ['*'], 'pending_page')
            ->appends($appends);

        $acceptedAppointments = (clone $query)
            ->where('status', AppointmentStatus::Accepted->value)
            ->paginate(10, ['*'], 'accepted_page')
            ->appends($appends);

        $refusedAppointments = (clone $query)
            ->where('status', AppointmentStatus::Refused->value)
            ->paginate(10, ['*'], 'refused_page')
            ->appends($appends);

        $statusCounts = Appointment::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $pending = (int) ($statusCounts[AppointmentStatus::Pending->value] ?? 0);
        $accepted = (int) ($statusCounts[AppointmentStatus::Accepted->value] ?? 0);
        $refused = (int) ($statusCounts[AppointmentStatus::Refused->value] ?? 0);

        $counts = [
            'all' => $pending + $accepted + $refused,
            'pending' => $pending,
            'accepted' => $accepted,
            'refused' => $refused,
        ];

        return view('admin.appointments.index', compact(
            'pendingAppointments',
            'acceptedAppointments',
            'refusedAppointments',
            'counts',
            'search',
        ));
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['accepted', 'refused'])],
            'doctor_note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($appointment, $validated): void {
                $lockedAppointment = Appointment::query()
                    ->whereKey($appointment->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($validated['status'] === AppointmentStatus::Accepted->value) {
                    $conflict = Appointment::query()
                        ->where('id', '!=', $lockedAppointment->getKey())
                        ->whereDate('appointment_date', $lockedAppointment->appointment_date->format('Y-m-d'))
                        ->where('appointment_time', $lockedAppointment->appointment_time)
                        ->whereIn('status', [
                            AppointmentStatus::Pending->value,
                            AppointmentStatus::Accepted->value,
                        ])
                        ->lockForUpdate()
                        ->exists();

                    if ($conflict) {
                        throw ValidationException::withMessages([
                            'status' => __('messages.validation.slot_taken'),
                        ]);
                    }
                }

                $lockedAppointment->update($validated);
            });
        } catch (QueryException $exception) {
            if ($this->isActiveSlotUniqueViolation($exception)) {
                throw ValidationException::withMessages([
                    'status' => __('messages.validation.slot_taken'),
                ]);
            }

            throw $exception;
        }

        $appointment->refresh();

        $redirect = back()->with('success', __('messages.status_updated'));

        if ($request->boolean('notify')) {
            $redirect->with('whatsapp_url', $appointment->whatsappUrl());
        }

        return $redirect;
    }

    private function isPhoneSearch(string $search): bool
    {
        return preg_match('/^[0-9+\s().-]+$/', $search) === 1
            && preg_match('/\d/', $search) === 1;
    }

    private function isActiveSlotUniqueViolation(QueryException $exception): bool
    {
        $message = $exception->getMessage();

        return str_contains($message, 'appointments_active_slot_unique')
            || (str_contains($message, 'appointment_date') && str_contains($message, 'appointment_time'));
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return back()->with('success', __('messages.appointment_deleted'));
    }
}
