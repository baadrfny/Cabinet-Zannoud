<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCabinetSettingsRequest;
use App\Models\CabinetSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $setting = CabinetSetting::current();

        return view('admin.settings', compact('setting'));
    }

    public function update(UpdateCabinetSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $hours = [];

        foreach (config('cabinet.days') as $day) {
            $open = $validated['hours'][$day]['open'] ?? null;
            $close = $validated['hours'][$day]['close'] ?? null;

            $hours[$day] = filled($open) && filled($close)
                ? ['open' => $open, 'close' => $close]
                : null;
        }

        $closedDates = collect($validated['closed_dates'] ?? [])
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        CabinetSetting::current()->update([
            'booking_enabled' => (bool) $validated['booking_enabled'],
            'hours' => $hours,
            'closed_dates' => $closedDates,
        ]);

        return back()->with('success', __('messages.settings_updated'));
    }
}
