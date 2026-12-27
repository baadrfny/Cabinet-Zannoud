<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\Insurance;
use App\Enums\VisitType;
use App\Models\Appointment;
use App\Models\CabinetSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Mohamed El Amrani',
            'phone' => '06 12 34 56 78',
            'email' => 'mohamed@example.com',
            'appointment_date' => $this->nextOpenDate(),
            'appointment_time' => '09:00',
            'visit_type' => VisitType::Consultation->value,
            'insurance' => Insurance::Cnss->value,
            'reason' => 'Douleurs rénales depuis deux jours.',
        ], $overrides);
    }

    private function nextOpenDate(): string
    {
        $date = Carbon::tomorrow();

        while ($date->isSunday()) {
            $date->addDay();
        }

        return $date->format('Y-m-d');
    }

    public function test_patient_can_submit_a_booking_request(): void
    {
        $this->post(route('appointments.store'), $this->validPayload())
            ->assertRedirect(route('appointments.confirmation'))
            ->assertSessionHas('success', __('messages.booking_success'));

        $appointment = Appointment::query()->sole();

        $this->assertSame('Mohamed El Amrani', $appointment->full_name);
        $this->assertSame('+212612345678', $appointment->phone);
        $this->assertSame(AppointmentStatus::Pending, $appointment->status);
        $this->assertSame($this->nextOpenDate(), $appointment->appointment_date->format('Y-m-d'));
        $this->assertSame('09:00', $appointment->appointment_time);
        $this->assertMatchesRegularExpression('/^ZN-[A-Z0-9]{4}$/', $appointment->tracking_code);
        $this->assertSame(VisitType::Consultation, $appointment->visit_type);
        $this->assertSame(Insurance::Cnss, $appointment->insurance);
        $this->assertSame('fr', $appointment->locale);
    }

    public function test_confirmation_page_displays_the_copyable_tracking_code(): void
    {
        $this->post(route('appointments.store'), $this->validPayload());

        $appointment = Appointment::query()->sole();

        $this->withSession(['booked_appointment_id' => $appointment->id])
            ->get(route('appointments.confirmation'))
            ->assertOk()
            ->assertSee($appointment->tracking_code)
            ->assertSee(__('messages.confirmation.copy'))
            ->assertSee(__('messages.confirmation.keep_code'));
    }

    public function test_confirmation_page_survives_a_refresh_after_booking(): void
    {
        $this->post(route('appointments.store'), $this->validPayload())
            ->assertRedirect(route('appointments.confirmation'));

        $appointment = Appointment::query()->sole();

        $this->get(route('appointments.confirmation'))
            ->assertOk()
            ->assertSee($appointment->tracking_code);

        $this->get(route('appointments.confirmation'))
            ->assertOk()
            ->assertSee($appointment->tracking_code);
    }

    public function test_header_shows_a_confirmation_link_after_booking(): void
    {
        $this->post(route('appointments.store'), $this->validPayload())
            ->assertRedirect(route('appointments.confirmation'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('appointments.confirmation'))
            ->assertSee(__('messages.nav.confirmation'));
    }

    public function test_booking_defaults_insurance_and_stores_the_active_locale(): void
    {
        $payload = $this->validPayload();
        unset($payload['insurance']);

        $this->withSession(['locale' => 'ar'])
            ->post(route('appointments.store'), $payload)
            ->assertRedirect(route('appointments.confirmation'));

        $appointment = Appointment::query()->sole();

        $this->assertSame(Insurance::None, $appointment->insurance);
        $this->assertSame('ar', $appointment->locale);
    }

    public function test_booking_rejects_an_invalid_moroccan_phone(): void
    {
        $this->post(route('appointments.store'), $this->validPayload(['phone' => '12345']))
            ->assertSessionHasErrors('phone');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_rejects_a_past_date(): void
    {
        $this->post(route('appointments.store'), $this->validPayload([
            'appointment_date' => Carbon::yesterday()->format('Y-m-d'),
        ]))->assertSessionHasErrors('appointment_date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_rejects_a_closed_date(): void
    {
        $date = $this->nextOpenDate();

        CabinetSetting::current()->update(['closed_dates' => [$date]]);

        $this->post(route('appointments.store'), $this->validPayload(['appointment_date' => $date]))
            ->assertSessionHasErrors('appointment_date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_rejects_a_slot_outside_opening_hours(): void
    {
        $this->post(route('appointments.store'), $this->validPayload([
            'appointment_time' => '23:00',
        ]))->assertSessionHasErrors('appointment_time');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_rejects_a_double_booking_for_the_same_date_and_time(): void
    {
        $payload = $this->validPayload();

        $this->post(route('appointments.store'), $payload)
            ->assertRedirect(route('appointments.confirmation'));

        $this->post(route('appointments.store'), array_merge($payload, [
            'full_name' => 'Salma Bennani',
            'phone' => '06 98 76 54 32',
            'email' => 'salma@example.com',
        ]))->assertSessionHasErrors('appointment_time');

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_refused_appointments_free_up_the_slot_again(): void
    {
        $payload = $this->validPayload();

        $appointment = Appointment::factory()->refused()->create([
            'appointment_date' => $payload['appointment_date'],
            'appointment_time' => $payload['appointment_time'],
        ]);

        $this->post(route('appointments.store'), $payload)
            ->assertRedirect(route('appointments.confirmation'));

        $this->assertDatabaseCount('appointments', 2);
        $this->assertSame(AppointmentStatus::Refused, $appointment->refresh()->status);
    }

    public function test_available_slots_endpoint_returns_exact_times_and_marks_booked_slots(): void
    {
        $date = $this->nextOpenDate();

        Appointment::factory()->accepted()->create([
            'appointment_date' => $date,
            'appointment_time' => '09:00',
        ]);

        $response = $this->getJson(route('appointments.slots', ['date' => $date]))
            ->assertOk()
            ->assertJsonPath('date', $date)
            ->assertJsonPath('closed', false);

        $slots = collect($response->json('slots'));

        $this->assertTrue($slots->contains(fn (array $slot): bool => $slot['time'] === '09:00' && $slot['available'] === false));
        $this->assertTrue($slots->contains(fn (array $slot): bool => $slot['time'] === '09:30' && $slot['available'] === true));
    }

    public function test_booking_is_rejected_when_online_requests_are_disabled(): void
    {
        CabinetSetting::current()->update(['booking_enabled' => false]);

        $this->post(route('appointments.store'), $this->validPayload())
            ->assertSessionHasErrors('appointment_date');

        $this->assertDatabaseCount('appointments', 0);
    }
}
