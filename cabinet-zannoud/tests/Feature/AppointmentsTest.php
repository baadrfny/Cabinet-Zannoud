<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_appointments(): void
    {
        $appointment = Appointment::factory()->create();

        $this->get(route('admin.appointments.index'))->assertRedirect(route('login'));
        $this->patch(route('admin.appointments.updateStatus', $appointment), [
            'status' => AppointmentStatus::Accepted->value,
        ])->assertRedirect(route('login'));
        $this->delete(route('admin.appointments.destroy', $appointment))->assertRedirect(route('login'));
    }

    public function test_doctor_sees_all_appointment_requests_with_status_counts(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->create(['full_name' => 'Patient En Attente']);
        Appointment::factory()->accepted()->create(['full_name' => 'Patient Accepté']);
        Appointment::factory()->refused()->create(['full_name' => 'Patient Refusé']);

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index'))
            ->assertOk()
            ->assertSee('Demandes de rendez-vous')
            ->assertSee('Patient En Attente')
            ->assertSee('Patient Accepté')
            ->assertSee('Patient Refusé')
            ->assertSee('Toutes <span class="opacity-70">(3)</span>', false)
            ->assertSee('data-appointment-drawer', false)
            ->assertSee('data-status-modal', false);
    }

    public function test_doctor_can_filter_appointments_by_status(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->accepted()->create(['full_name' => 'Patient Accepté']);
        Appointment::factory()->create(['full_name' => 'Patient En Attente']);

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index', ['status' => 'accepted']))
            ->assertOk()
            ->assertSee('Patient Accepté')
            ->assertDontSee('Patient En Attente');

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Patient En Attente')
            ->assertDontSee('Patient Accepté');

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index', ['status' => 'refused']))
            ->assertOk()
            ->assertSee('Aucune demande de rendez-vous');
    }

    public function test_doctor_can_search_appointments_by_name_or_phone(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->create(['full_name' => 'Salma Bennani', 'phone' => '0612345678']);
        Appointment::factory()->create(['full_name' => 'Omar Alami', 'phone' => '0698765432']);

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index', ['search' => 'Bennani']))
            ->assertOk()
            ->assertSee('Salma Bennani')
            ->assertDontSee('Omar Alami');

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index', ['search' => '0698']))
            ->assertOk()
            ->assertSee('Omar Alami')
            ->assertDontSee('Salma Bennani');
    }

    public function test_doctor_can_accept_a_request_with_a_note_and_whatsapp_notification(): void
    {
        $doctor = User::factory()->create();
        $appointment = Appointment::factory()->create([
            'phone' => '0612345678',
            'locale' => 'fr',
        ]);

        $response = $this->actingAs($doctor)->patch(
            route('admin.appointments.updateStatus', $appointment),
            [
                'status' => AppointmentStatus::Accepted->value,
                'doctor_note' => 'Venez à 10h30',
                'notify' => '1',
            ],
        );

        $response->assertRedirect()->assertSessionHas('success');

        $whatsappUrl = session('whatsapp_url');

        $this->assertIsString($whatsappUrl);
        $this->assertStringStartsWith('https://wa.me/212612345678?text=', $whatsappUrl);
        $this->assertStringContainsString(rawurlencode('Venez à 10h30'), $whatsappUrl);

        $appointment->refresh();

        $this->assertSame(AppointmentStatus::Accepted, $appointment->status);
        $this->assertSame('Venez à 10h30', $appointment->doctor_note);
    }

    public function test_doctor_can_refuse_a_request_without_triggering_whatsapp(): void
    {
        $doctor = User::factory()->create();
        $appointment = Appointment::factory()->create();

        $this->actingAs($doctor)
            ->patch(route('admin.appointments.updateStatus', $appointment), [
                'status' => AppointmentStatus::Refused->value,
                'doctor_note' => 'Cabinet complet ce jour.',
            ])
            ->assertRedirect()
            ->assertSessionMissing('whatsapp_url');

        $this->assertSame(AppointmentStatus::Refused, $appointment->refresh()->status);
    }

    public function test_status_update_rejects_invalid_values(): void
    {
        $doctor = User::factory()->create();
        $appointment = Appointment::factory()->create();

        $this->actingAs($doctor)
            ->patch(route('admin.appointments.updateStatus', $appointment), [
                'status' => AppointmentStatus::Pending->value,
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_doctor_can_delete_a_request(): void
    {
        $doctor = User::factory()->create();
        $appointment = Appointment::factory()->create();

        $this->actingAs($doctor)
            ->delete(route('admin.appointments.destroy', $appointment))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }
}
