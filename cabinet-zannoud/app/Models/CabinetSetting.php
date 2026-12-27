<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable(['booking_enabled', 'hours', 'closed_dates'])]
class CabinetSetting extends Model
{
    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'booking_enabled' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_enabled' => 'boolean',
            'hours' => 'array',
            'closed_dates' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([
            'booking_enabled' => true,
            'hours' => config('cabinet.hours'),
            'closed_dates' => [],
        ]);
    }

    /**
     * Opening hours for a given day key (mon..sun), or null when the cabinet is closed.
     *
     * @return array{open: string, close: string}|null
     */
    public function hoursFor(string $day): ?array
    {
        $hours = is_array($this->hours) ? $this->hours : config('cabinet.hours');

        return $hours[$day] ?? null;
    }

    public function isClosedOn(string $date): bool
    {
        return in_array($date, $this->closed_dates ?? [], true);
    }

    /**
     * Exact bookable start times for a given date, based on the cabinet opening hours.
     *
     * @return list<string>
     */
    public function timeSlotsFor(string $date): array
    {
        $timezone = config('app.timezone');

        try {
            $day = Carbon::createFromFormat('Y-m-d', $date, $timezone)->startOfDay();
        } catch (\Throwable) {
            return [];
        }

        if ($day->format('Y-m-d') !== $date) {
            return [];
        }

        $dayKeys = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        $hours = $this->hoursFor($dayKeys[$day->dayOfWeekIso - 1]);

        if (! $hours || empty($hours['open']) || empty($hours['close'])) {
            return [];
        }

        $interval = max(1, (int) config('cabinet.slot_minutes', 30));
        $cursor = Carbon::createFromFormat('Y-m-d H:i', $date.' '.$hours['open'], $timezone);
        $closesAt = Carbon::createFromFormat('Y-m-d H:i', $date.' '.$hours['close'], $timezone);
        $slots = [];

        while ($cursor->copy()->addMinutes($interval)->lte($closesAt)) {
            $slots[] = $cursor->format('H:i');
            $cursor->addMinutes($interval);
        }

        return $slots;
    }

    /**
     * Upcoming closed dates, formatted for display in the current locale.
     *
     * @return list<string>
     */
    public function upcomingClosedDates(int $limit = 3): array
    {
        $timezone = config('app.timezone');
        $today = now($timezone)->toDateString();

        return collect($this->closed_dates ?? [])
            ->filter(fn (string $date): bool => $date >= $today)
            ->sort()
            ->take($limit)
            ->map(fn (string $date): string => Carbon::createFromFormat('Y-m-d', $date, $timezone)->translatedFormat('d F Y'))
            ->values()
            ->all();
    }
}
