<?php

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Enums\VisitType;
use App\Models\Appointment;
use App\Models\CabinetSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statusCounts = Appointment::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $pending = (int) ($statusCounts[AppointmentStatus::Pending->value] ?? 0);
        $accepted = (int) ($statusCounts[AppointmentStatus::Accepted->value] ?? 0);
        $refused = (int) ($statusCounts[AppointmentStatus::Refused->value] ?? 0);
        $total = $pending + $accepted + $refused;

        $stats = [
            'total' => $total,
            'this_week' => Appointment::query()->where('created_at', '>=', now()->startOfWeek())->count(),
            'pending' => $pending,
            'accepted' => $accepted,
            'refused' => $refused,
            'acceptance_rate' => $total > 0 ? (int) round($accepted / $total * 100) : 0,
        ];

        $visitCounts = Appointment::query()
            ->selectRaw('visit_type, count(*) as aggregate')
            ->groupBy('visit_type')
            ->pluck('aggregate', 'visit_type');

        $createdAt = Appointment::query()
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->pluck('created_at');

        $chartData = [
            'trends' => $this->buildTrends($createdAt),
            'status' => [
                'labels' => [
                    AppointmentStatus::Pending->label(),
                    AppointmentStatus::Accepted->label(),
                    AppointmentStatus::Refused->label(),
                ],
                'values' => [$pending, $accepted, $refused],
            ],
            'visitTypes' => [
                'labels' => collect(VisitType::cases())->map(fn (VisitType $type): string => $type->label())->all(),
                'values' => collect(VisitType::cases())
                    ->map(fn (VisitType $type): int => (int) ($visitCounts[$type->value] ?? 0))
                    ->all(),
            ],
        ];

        $todayAppointments = Appointment::query()
            ->where('status', AppointmentStatus::Accepted->value)
            ->whereDate('preferred_date', Carbon::today())
            ->orderByRaw("case when preferred_period = 'morning' then 0 else 1 end")
            ->orderBy('full_name')
            ->limit(5)
            ->get();

        $bookingEnabled = CabinetSetting::current()->booking_enabled;

        return view('admin.dashboard', compact('stats', 'chartData', 'todayAppointments', 'bookingEnabled'));
    }

    /**
     * @param  Collection<int, Carbon>  $createdAt
     * @return array<string, array{labels: list<string>, values: list<int>}>
     */
    private function buildTrends(Collection $createdAt): array
    {
        $byDay = $createdAt->groupBy(fn (Carbon $date): string => $date->format('Y-m-d'))->map->count();
        $byMonth = $createdAt->groupBy(fn (Carbon $date): string => $date->format('Y-m'))->map->count();

        $week = ['labels' => [], 'values' => []];
        $month = ['labels' => [], 'values' => []];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $week['labels'][] = $date->translatedFormat('D d/m');
            $week['values'][] = (int) ($byDay[$date->format('Y-m-d')] ?? 0);
        }

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $month['labels'][] = $date->format('d/m');
            $month['values'][] = (int) ($byDay[$date->format('Y-m-d')] ?? 0);
        }

        $year = ['labels' => [], 'values' => []];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::today()->startOfMonth()->subMonths($i);
            $year['labels'][] = $date->translatedFormat('M Y');
            $year['values'][] = (int) ($byMonth[$date->format('Y-m')] ?? 0);
        }

        return ['week' => $week, 'month' => $month, 'year' => $year];
    }
}
