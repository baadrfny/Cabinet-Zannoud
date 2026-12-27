<?php

namespace Tests\Feature;

use App\Enums\Insurance;
use App\Enums\VisitType;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TimezoneTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_application_timezone_is_africa_casablanca(): void
    {
        $this->assertSame('Africa/Casablanca', config('app.timezone'));

        Carbon::setTestNow(Carbon::create(2026, 6, 15, 23, 30, 0, 'UTC'));

        $this->assertSame('2026-06-16 00:30', now()->format('Y-m-d H:i'));
        $this->assertSame('Africa/Casablanca', now()->timezoneName);
    }

    public function test_today_and_tomorrow_follow_the_casablanca_date_boundary(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 6, 15, 23, 30, 0, 'UTC'));

        $this->getJson(route('appointments.slots', ['date' => '2026-06-15']))
            ->assertOk()
            ->assertJsonPath('past', true);

        $todayResponse = $this->getJson(route('appointments.slots', ['date' => '2026-06-16']))
            ->assertOk()
            ->assertJsonPath('past', false)
            ->assertJsonPath('closed', false);

        $todaySlots = collect($todayResponse->json('slots'));
        $this->assertTrue($todaySlots->contains(fn (array $slot): bool => $slot['time'] === '08:30' && $slot['available'] === true));

        $this->post(route('appointments.store'), $this->validPayload([
            'appointment_date' => '2026-06-15',
        ]))->assertSessionHasErrors('appointment_date');

        $this->post(route('appointments.store'), $this->validPayload([
            'appointment_date' => '2026-06-16',
            'appointment_time' => '08:30',
        ]))->assertRedirect(route('appointments.confirmation'));

        $this->assertDatabaseCount('appointments', 1);
        $this->assertSame('2026-06-16', Appointment::query()->sole()->appointment_date->format('Y-m-d'));
    }

    public function test_sunday_is_closed_and_tomorrow_monday_is_open_in_casablanca(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 6, 14, 10, 0, 0, 'Africa/Casablanca'));

        $this->assertTrue(now()->isSunday());
        $this->assertSame('2026-06-14', now()->toDateString());

        $this->getJson(route('appointments.slots', ['date' => '2026-06-14']))
            ->assertOk()
            ->assertJsonPath('closed', true)
            ->assertJsonPath('slots', []);

        $mondayResponse = $this->getJson(route('appointments.slots', ['date' => '2026-06-15']))
            ->assertOk()
            ->assertJsonPath('closed', false);

        $mondaySlots = collect($mondayResponse->json('slots'));
        $this->assertTrue($mondaySlots->contains(fn (array $slot): bool => $slot['time'] === '09:00' && $slot['available'] === true));

        $this->post(route('appointments.store'), $this->validPayload([
            'appointment_date' => '2026-06-14',
        ]))->assertSessionHasErrors('appointment_date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_sunday_crossing_utc_midnight_becomes_monday_today_in_casablanca(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 6, 14, 23, 30, 0, 'UTC'));

        $this->assertTrue(now()->isMonday());
        $this->assertSame('2026-06-15', now()->toDateString());

        $this->getJson(route('appointments.slots', ['date' => '2026-06-14']))
            ->assertOk()
            ->assertJsonPath('closed', true)
            ->assertJsonPath('past', true);

        $this->getJson(route('appointments.slots', ['date' => '2026-06-15']))
            ->assertOk()
            ->assertJsonPath('closed', false)
            ->assertJsonPath('past', false);

        $this->post(route('appointments.store'), $this->validPayload([
            'appointment_date' => '2026-06-14',
        ]))->assertSessionHasErrors('appointment_date');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Mohamed El Amrani',
            'phone' => '06 12 34 56 78',
            'email' => 'mohamed@example.com',
            'appointment_date' => '2026-06-16',
            'appointment_time' => '09:00',
            'visit_type' => VisitType::Consultation->value,
            'insurance' => Insurance::Cnss->value,
            'reason' => 'Douleurs rénales depuis deux jours.',
        ], $overrides);
    }
}
