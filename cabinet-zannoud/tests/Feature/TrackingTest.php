<?php

namespace Tests\Feature;

use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_page_renders_the_search_form(): void
    {
        $this->get(route('appointments.track'))
            ->assertOk()
            ->assertSee('class="sv"', false)
            ->assertSee(__('messages.tracking.heading'))
            ->assertSee(__('messages.tracking.form_title'))
            ->assertSee(__('messages.tracking.code_label'));
    }

    public function test_patient_can_track_an_appointment_with_code_and_phone(): void
    {
        $appointment = Appointment::factory()->accepted()->create([
            'full_name' => 'Salma Bennani',
            'phone' => '0612345678',
        ]);

        $this->post(route('appointments.track.search'), [
            'tracking_code' => strtolower($appointment->tracking_code),
            'phone' => '06 12 34 56 78',
        ])
            ->assertRedirect(route('appointments.track'))
            ->assertSessionHas('tracked_appointment_id', $appointment->id);

        $this->withSession(['tracked_appointment_id' => $appointment->id])
            ->get(route('appointments.track'))
            ->assertOk()
            ->assertSee('Salma Bennani')
            ->assertSee($appointment->tracking_code)
            ->assertSee($appointment->appointment_time)
            ->assertSee(__('messages.status.accepted'));
    }

    public function test_tracking_with_a_wrong_phone_number_does_not_reveal_the_appointment(): void
    {
        $appointment = Appointment::factory()->create([
            'phone' => '0612345678',
        ]);

        $this->from(route('appointments.track'))
            ->post(route('appointments.track.search'), [
                'tracking_code' => $appointment->tracking_code,
                'phone' => '0698765432',
            ])
            ->assertRedirect(route('appointments.track'))
            ->assertSessionHasErrors('tracking_code')
            ->assertSessionMissing('tracked_appointment_id');
    }

    public function test_refused_appointment_displays_the_doctor_note(): void
    {
        $appointment = Appointment::factory()->refused()->create([
            'doctor_note' => 'Cabinet complet ce jour, merci de choisir une autre date.',
        ]);

        $this->withSession(['tracked_appointment_id' => $appointment->id])
            ->get(route('appointments.track'))
            ->assertOk()
            ->assertSee('Cabinet complet ce jour, merci de choisir une autre date.')
            ->assertSee(__('messages.status.refused'));
    }

    public function test_tracking_status_labels_are_translated_in_arabic(): void
    {
        $appointment = Appointment::factory()->create();

        $this->withSession([
            'locale' => 'ar',
            'tracked_appointment_id' => $appointment->id,
        ])
            ->get(route('appointments.track'))
            ->assertOk()
            ->assertSee('قيد الانتظار')
            ->assertSee('dir="rtl"', false);
    }
}
