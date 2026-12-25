<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $status = in_array($status, ['pending', 'accepted', 'refused'], true) ? $status : null;
        $search = trim($request->string('search')->toString());

        $query = Appointment::query()->latest();

        if ($status !== null) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $appointments = $query->paginate(15)->withQueryString();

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

        return view('admin.appointments.index', compact('appointments', 'counts', 'status', 'search'));
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['accepted', 'refused'])],
            'doctor_note' => ['nullable', 'string', 'max:500'],
        ]);

        $appointment->update($validated);

        $redirect = back()->with('success', __('messages.status_updated'));

        if ($request->boolean('notify')) {
            $redirect->with('whatsapp_url', $appointment->whatsappUrl());
        }

        return $redirect;
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return back()->with('success', __('messages.appointment_deleted'));
    }
}
