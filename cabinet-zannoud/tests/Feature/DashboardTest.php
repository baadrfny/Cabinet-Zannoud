<?php

namespace Tests\Feature;

use App\Enums\PreferredPeriod;
use App\Models\Appointment;
use App\Models\CabinetSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_the_dashboard_or_settings(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_overview_stats_and_todays_accepted_appointments(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->accepted()->create([
            'full_name' => 'Patient Matin',
            'preferred_date' => today()->format('Y-m-d'),
            'preferred_period' => PreferredPeriod::Morning,
        ]);
        Appointment::factory()->accepted()->create([
            'full_name' => 'Patient AprèsMidi',
            'preferred_date' => today()->format('Y-m-d'),
            'preferred_period' => PreferredPeriod::Afternoon,
        ]);
        Appointment::factory()->create(['full_name' => 'Patient En Attente']);
        Appointment::factory()->accepted()->create([
            'full_name' => 'Patient Demain',
            'preferred_date' => today()->addDay()->format('Y-m-d'),
        ]);

        $this->actingAs($doctor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord')
            ->assertSee('Rendez-vous acceptés aujourd’hui')
            ->assertSeeInOrder(['Patient Matin', 'Patient AprèsMidi'])
            ->assertDontSee('Patient En Attente')
            ->assertDontSee('Patient Demain')
            ->assertSee('75%')
            ->assertSee(route('admin.appointments.index'), false)
            ->assertSee('?status=pending', false);
    }

    public function test_dashboard_renders_the_chart_payload(): void
    {
        $doctor = User::factory()->create();
        Appointment::factory()->create();

        $this->actingAs($doctor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('window.__dashboardCharts', false)
            ->assertSee('id="trendChart"', false)
            ->assertSee('id="statusChart"', false)
            ->assertSee('id="visitChart"', false);
    }

    public function test_dashboard_shows_an_empty_state_when_no_accepted_appointment_is_scheduled_today(): void
    {
        $doctor = User::factory()->create();

        $this->actingAs($doctor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Aucun rendez-vous accepté aujourd’hui');
    }

    public function test_dashboard_limits_todays_schedule_to_five_appointments(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->accepted()->count(6)->create([
            'preferred_date' => today()->format('Y-m-d'),
            'preferred_period' => PreferredPeriod::Morning,
        ]);

        $response = $this->actingAs($doctor)->get(route('admin.dashboard'));

        $response->assertOk();

        $this->assertSame(5, substr_count($response->getContent(), 'data-today-appointment'));
    }

    public function test_doctor_can_update_cabinet_settings(): void
    {
        $doctor = User::factory()->create();
        $hours = config('cabinet.hours');
        $hours['sun'] = ['open' => '09:00', 'close' => '12:00'];

        $this->actingAs($doctor)
            ->put(route('admin.settings.update'), [
                'booking_enabled' => '0',
                'hours' => $hours,
                'closed_dates' => ['2030-05-01', '', '2030-01-01'],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $setting = CabinetSetting::current()->refresh();

        $this->assertFalse($setting->booking_enabled);
        $this->assertSame(['open' => '09:00', 'close' => '12:00'], $setting->hoursFor('sun'));
        $this->assertSame(['2030-01-01', '2030-05-01'], $setting->closed_dates);
    }

    public function test_settings_reject_incomplete_opening_hours(): void
    {
        $doctor = User::factory()->create();
        $hours = config('cabinet.hours');
        $hours['mon'] = ['open' => '09:00', 'close' => null];

        $this->actingAs($doctor)
            ->put(route('admin.settings.update'), [
                'booking_enabled' => '1',
                'hours' => $hours,
            ])
            ->assertSessionHasErrors('hours.mon.open');
    }
}
