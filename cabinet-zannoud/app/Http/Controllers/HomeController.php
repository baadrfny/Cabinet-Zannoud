<?php

namespace App\Http\Controllers;

use App\Models\CabinetSetting;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->active()->ordered()->get();
        $setting = CabinetSetting::current();
        $closedDates = $setting->upcomingClosedDates();

        return view('home', compact('services', 'setting', 'closedDates'));
    }
}
