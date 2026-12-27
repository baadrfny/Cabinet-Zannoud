<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrackAppointmentRequest;
use App\Models\Appointment;
use App\Support\MoroccanPhone;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $appointmentId = $request->session()->get('tracked_appointment_id');

        $appointment = $appointmentId ? Appointment::query()->find($appointmentId) : null;

        return view('suivi', compact('appointment'));
    }

    public function search(TrackAppointmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $appointment = Appointment::query()
            ->where('tracking_code', $validated['tracking_code'])
            ->first();

        if (
            $appointment
            && filled($validated['phone'] ?? null)
            && MoroccanPhone::normalize($appointment->phone) !== $validated['phone']
        ) {
            $appointment = null;
        }

        if (! $appointment) {
            return back()
                ->withInput($request->only('tracking_code', 'phone'))
                ->withErrors(['tracking_code' => __('messages.tracking.not_found')]);
        }

        return to_route('appointments.track')
            ->with('tracked_appointment_id', $appointment->id);
    }
}
