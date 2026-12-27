<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\User;
use App\Support\MoroccanPhone;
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

        $pending = Appointment::factory()->create([
            'full_name' => 'Patient En Attente',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:00',
        ]);
        Appointment::factory()->accepted()->create([
            'full_name' => 'Patient Accepté',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:30',
        ]);
        Appointment::factory()->refused()->create([
            'full_name' => 'Patient Refusé',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '10:00',
        ]);

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index'))
            ->assertOk()
            ->assertSee('Demandes de rendez-vous')
            ->assertSee('Patient En Attente')
            ->assertSee($pending->tracking_code)
            ->assertSee($pending->appointment_time)
            ->assertSee('Patient Accepté')
            ->assertSee('Patient Refusé')
            ->assertSeeInOrder([
                'Toutes les demandes en attente',
                'Patient En Attente',
                'Demandes acceptées',
                'Patient Accepté',
                'Demandes refusées',
                'Patient Refusé',
            ])
            ->assertSee('data-appointment-drawer', false)
            ->assertSee('data-status-modal', false);
    }

    public function test_each_status_is_rendered_in_its_own_table(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->create([
            'full_name' => 'Patient En Attente',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:00',
        ]);
        Appointment::factory()->accepted()->create([
            'full_name' => 'Patient Accepté',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:30',
        ]);
        Appointment::factory()->refused()->create([
            'full_name' => 'Patient Refusé',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '10:00',
        ]);

        $content = $this->actingAs($doctor)
            ->get(route('admin.appointments.index'))
            ->assertOk()
            ->getContent();

        $pendingTable = strpos($content, 'data-appointment-table="pending-requests"');
        $acceptedTable = strpos($content, 'data-appointment-table="accepted-requests"');
        $refusedTable = strpos($content, 'data-appointment-table="refused-requests"');

        $pendingPatient = strpos($content, 'Patient En Attente');
        $acceptedPatient = strpos($content, 'Patient Accepté');
        $refusedPatient = strpos($content, 'Patient Refusé');

        $this->assertTrue($pendingPatient > $pendingTable && $pendingPatient < $acceptedTable);
        $this->assertTrue($acceptedPatient > $acceptedTable && $acceptedPatient < $refusedTable);
        $this->assertTrue($refusedPatient > $refusedTable);
    }

    public function test_doctor_can_search_appointments_by_name_or_phone(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->create([
            'full_name' => 'Salma Bennani',
            'phone' => '0612345678',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:00',
        ]);
        Appointment::factory()->create([
            'full_name' => 'Omar Alami',
            'phone' => '0698765432',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:30',
        ]);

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

    public function test_doctor_phone_search_matches_local_international_and_national_formats(): void
    {
        $doctor = User::factory()->create();

        $international = Appointment::factory()->create([
            'full_name' => 'Patient International',
            'phone' => '+212764480125',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:00',
        ]);
        $national = Appointment::factory()->create([
            'full_name' => 'Patient National',
            'phone' => '764480125',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:30',
        ]);
        Appointment::factory()->create([
            'full_name' => 'Autre Patient',
            'phone' => '+212600000000',
            'appointment_date' => '2030-01-01',
            'appointment_time' => '10:00',
        ]);

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index', ['search' => '0764480125']))
            ->assertOk()
            ->assertSee('Patient International')
            ->assertSee('Patient National')
            ->assertDontSee('Autre Patient');

        $this->assertSame('764480125', MoroccanPhone::nationalDigits($international->phone));
        $this->assertSame('764480125', MoroccanPhone::nationalDigits($national->phone));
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

    public function test_doctor_cannot_accept_an_appointment_that_conflicts_with_an_accepted_slot(): void
    {
        $doctor = User::factory()->create();

        Appointment::factory()->accepted()->create([
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:00',
        ]);
        $conflicting = Appointment::factory()->refused()->create([
            'appointment_date' => '2030-01-01',
            'appointment_time' => '09:00',
        ]);

        $this->actingAs($doctor)
            ->from(route('admin.appointments.index'))
            ->patch(route('admin.appointments.updateStatus', $conflicting), [
                'status' => AppointmentStatus::Accepted->value,
            ])
            ->assertRedirect(route('admin.appointments.index'))
            ->assertSessionHasErrors(['status' => __('messages.validation.slot_taken')]);

        $this->assertSame(AppointmentStatus::Refused, $conflicting->refresh()->status);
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
