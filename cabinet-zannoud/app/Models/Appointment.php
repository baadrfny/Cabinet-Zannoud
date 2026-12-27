<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\Insurance;
use App\Enums\VisitType;
use App\Support\MoroccanPhone;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'full_name',
    'phone',
    'email',
    'appointment_date',
    'appointment_time',
    'tracking_code',
    'visit_type',
    'insurance',
    'reason',
    'status',
    'doctor_note',
    'locale',
])]
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pending',
        'visit_type' => 'consultation',
        'insurance' => 'none',
        'locale' => 'fr',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'visit_type' => VisitType::class,
            'insurance' => Insurance::class,
            'status' => AppointmentStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment): void {
            if (blank($appointment->tracking_code)) {
                $appointment->tracking_code = static::generateTrackingCode();
            }
        });
    }

    public static function generateTrackingCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = 'ZN-';

            for ($i = 0; $i < 4; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (static::query()->where('tracking_code', $code)->exists());

        return $code;
    }

    /**
     * @return list<string>
     */
    public static function bookedTimesFor(string $date): array
    {
        return static::query()
            ->whereDate('appointment_date', $date)
            ->whereIn('status', [
                AppointmentStatus::Pending->value,
                AppointmentStatus::Accepted->value,
            ])
            ->pluck('appointment_time')
            ->map(fn (?string $time): string => substr((string) $time, 0, 5))
            ->unique()
            ->values()
            ->all();
    }

    protected function appointmentTime(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?string => $value !== null && $value !== '' ? substr($value, 0, 5) : null,
            set: fn (?string $value): ?string => $value !== null && $value !== '' ? substr($value, 0, 5) : null,
        );
    }

    /**
     * Build a wa.me link with a pre-filled message in the patient's language.
     */
    public function whatsappUrl(): string
    {
        $locale = in_array($this->locale, ['fr', 'ar'], true) ? $this->locale : 'fr';

        $note = filled($this->doctor_note)
            ? __('messages.whatsapp.note_prefix', ['note' => $this->doctor_note], $locale)
            : '';

        $key = match ($this->status) {
            AppointmentStatus::Accepted => 'messages.whatsapp.accepted',
            AppointmentStatus::Refused => 'messages.whatsapp.refused',
            AppointmentStatus::Pending => 'messages.whatsapp.pending_contact',
        };

        $message = __($key, [
            'name' => $this->full_name,
            'date' => $this->appointment_date?->copy()->locale($locale)->translatedFormat('l d F Y') ?? '',
            'time' => $this->appointment_time ?? '',
            'note' => $note,
        ], $locale);

        $message = trim(preg_replace('/ {2,}/u', ' ', $message) ?? $message);

        return 'https://wa.me/'.MoroccanPhone::whatsappNumber($this->phone).'?text='.rawurlencode($message);
    }
}
