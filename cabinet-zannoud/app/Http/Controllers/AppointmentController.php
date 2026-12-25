<?php

namespace App\Http\Controllers;

use App\Enums\Insurance;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['insurance'] ??= Insurance::None->value;
        $data['locale'] = app()->getLocale();

        Appointment::create($data);

        return to_route('home')
            ->withFragment('rendez-vous')
            ->with('success', __('messages.booking_success'));
    }
}
