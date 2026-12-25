<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\Insurance;
use App\Enums\PreferredPeriod;
use App\Enums\VisitType;
use App\Support\MoroccanPhone;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'full_name',
    'phone',
    'email',
    'preferred_date',
    'preferred_period',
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
            'preferred_date' => 'date',
            'preferred_period' => PreferredPeriod::class,
            'visit_type' => VisitType::class,
            'insurance' => Insurance::class,
            'status' => AppointmentStatus::class,
        ];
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
            'date' => $this->preferred_date?->copy()->locale($locale)->translatedFormat('l d F Y') ?? '',
            'period' => $this->preferred_period->label($locale),
            'note' => $note,
        ], $locale);

        $message = trim(preg_replace('/ {2,}/u', ' ', $message) ?? $message);

        return 'https://wa.me/'.MoroccanPhone::whatsappNumber($this->phone).'?text='.rawurlencode($message);
    }
}
