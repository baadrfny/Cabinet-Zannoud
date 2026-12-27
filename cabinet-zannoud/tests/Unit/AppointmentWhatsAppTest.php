<?php

namespace Tests\Unit;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Tests\TestCase;

class AppointmentWhatsAppTest extends TestCase
{
    public function test_whatsapp_url_is_prefilled_in_french_for_accepted_requests(): void
    {
        $appointment = $this->makeAppointment([
            'locale' => 'fr',
            'status' => AppointmentStatus::Accepted,
            'doctor_note' => 'Venez à 10h30',
        ]);

        $url = $appointment->whatsappUrl();

        $this->assertStringStartsWith('https://wa.me/212612345678?text=', $url);

        $message = $this->messageFromUrl($url);

        $this->assertStringContainsString('Salma Bennani', $message);
        $this->assertStringContainsString('09:00', $message);
        $this->assertStringContainsString('Venez à 10h30', $message);
        $this->assertStringContainsString('confirmé', $message);
    }

    public function test_whatsapp_url_uses_arabic_for_arabic_patients(): void
    {
        $appointment = $this->makeAppointment([
            'locale' => 'ar',
            'status' => AppointmentStatus::Refused,
            'doctor_note' => 'العيادة مغلقة',
        ]);

        $message = $this->messageFromUrl($appointment->whatsappUrl());

        $this->assertStringContainsString('Salma Bennani', $message);
        $this->assertStringContainsString('العيادة مغلقة', $message);
        $this->assertStringNotContainsString('confirmé', $message);
    }

    public function test_whatsapp_url_for_pending_request_asks_for_patience(): void
    {
        $appointment = $this->makeAppointment([
            'locale' => 'fr',
            'status' => AppointmentStatus::Pending,
        ]);

        $message = $this->messageFromUrl($appointment->whatsappUrl());

        $this->assertStringContainsString('Salma Bennani', $message);
        $this->assertStringContainsString('bien reçu', $message);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeAppointment(array $overrides): Appointment
    {
        return new Appointment(array_merge([
            'full_name' => 'Salma Bennani',
            'phone' => '06 12 34 56 78',
            'appointment_date' => '2026-12-22',
            'appointment_time' => '09:00',
            'locale' => 'fr',
            'status' => AppointmentStatus::Pending,
            'doctor_note' => null,
        ], $overrides));
    }

    private function messageFromUrl(string $url): string
    {
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        return (string) ($query['text'] ?? '');
    }
}
