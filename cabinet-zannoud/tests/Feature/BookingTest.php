<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\Insurance;
use App\Enums\PreferredPeriod;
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
            'preferred_date' => Carbon::tomorrow()->format('Y-m-d'),
            'preferred_period' => PreferredPeriod::Morning->value,
            'visit_type' => VisitType::Consultation->value,
            'insurance' => Insurance::Cnss->value,
            'reason' => 'Douleurs rénales depuis deux jours.',
        ], $overrides);
    }

    public function test_patient_can_submit_a_booking_request(): void
    {
        $this->post(route('appointments.store'), $this->validPayload())
            ->assertRedirect(route('home').'#rendez-vous')
            ->assertSessionHas('success', __('messages.booking_success'));

        $appointment = Appointment::query()->sole();

        $this->assertSame('Mohamed El Amrani', $appointment->full_name);
        $this->assertSame('+212612345678', $appointment->phone);
        $this->assertSame(AppointmentStatus::Pending, $appointment->status);
        $this->assertSame(PreferredPeriod::Morning, $appointment->preferred_period);
        $this->assertSame(VisitType::Consultation, $appointment->visit_type);
        $this->assertSame(Insurance::Cnss, $appointment->insurance);
        $this->assertSame('fr', $appointment->locale);
    }

    public function test_booking_defaults_insurance_and_stores_the_active_locale(): void
    {
        $payload = $this->validPayload();
        unset($payload['insurance']);

        $this->withSession(['locale' => 'ar'])
            ->post(route('appointments.store'), $payload)
            ->assertRedirect(route('home').'#rendez-vous');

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
            'preferred_date' => Carbon::yesterday()->format('Y-m-d'),
        ]))->assertSessionHasErrors('preferred_date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_rejects_a_closed_date(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');

        CabinetSetting::current()->update(['closed_dates' => [$date]]);

        $this->post(route('appointments.store'), $this->validPayload(['preferred_date' => $date]))
            ->assertSessionHasErrors('preferred_date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_is_rejected_when_online_requests_are_disabled(): void
    {
        CabinetSetting::current()->update(['booking_enabled' => false]);

        $this->post(route('appointments.store'), $this->validPayload())
            ->assertSessionHasErrors('preferred_date');

        $this->assertDatabaseCount('appointments', 0);
    }
}
