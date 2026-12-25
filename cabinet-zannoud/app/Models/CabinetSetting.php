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
     * Upcoming closed dates, formatted for display in the current locale.
     *
     * @return list<string>
     */
    public function upcomingClosedDates(int $limit = 3): array
    {
        $today = now()->toDateString();

        return collect($this->closed_dates ?? [])
            ->filter(fn (string $date): bool => $date >= $today)
            ->sort()
            ->take($limit)
            ->map(fn (string $date): string => Carbon::createFromFormat('Y-m-d', $date)->translatedFormat('d F Y'))
            ->values()
            ->all();
    }
}
