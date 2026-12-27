<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\CabinetSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_stay_french_when_the_session_locale_is_arabic(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->accepted()->create([
            'appointment_date' => today()->format('Y-m-d'),
            'appointment_time' => '09:00',
        ]);

        $this->actingAs($doctor)
            ->withSession(['locale' => 'ar'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord')
            ->assertSee('Première consultation');

        $this->assertSame('fr', app()->getLocale());
    }

    public function test_login_page_stays_french_when_the_session_locale_is_arabic(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Espace du médecin');

        $this->assertSame('fr', app()->getLocale());
    }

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
            'appointment_date' => today()->format('Y-m-d'),
            'appointment_time' => '09:00',
        ]);
        Appointment::factory()->accepted()->create([
            'full_name' => 'Patient AprèsMidi',
            'appointment_date' => today()->format('Y-m-d'),
            'appointment_time' => '14:00',
        ]);
        Appointment::factory()->create([
            'full_name' => 'Patient En Attente',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:00',
        ]);
        Appointment::factory()->accepted()->create([
            'full_name' => 'Patient Demain',
            'appointment_date' => today()->addDay()->format('Y-m-d'),
            'appointment_time' => '09:00',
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
            ->assertSee('#pending-requests', false);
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

        foreach (['08:30', '09:00', '09:30', '10:00', '10:30', '11:00'] as $time) {
            Appointment::factory()->accepted()->create([
                'appointment_date' => today()->format('Y-m-d'),
                'appointment_time' => $time,
            ]);
        }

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
