<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Enums\Insurance;
use App\Enums\PreferredPeriod;
use App\Enums\VisitType;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'phone' => '06'.fake()->numerify('########'),
            'email' => fake()->safeEmail(),
            'preferred_date' => fake()->dateTimeBetween('today', '+2 weeks')->format('Y-m-d'),
            'preferred_period' => fake()->randomElement(PreferredPeriod::cases()),
            'visit_type' => fake()->randomElement(VisitType::cases()),
            'insurance' => fake()->randomElement(Insurance::cases()),
            'reason' => fake()->optional()->sentence(),
            'status' => AppointmentStatus::Pending,
            'doctor_note' => null,
            'locale' => 'fr',
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => AppointmentStatus::Accepted,
        ]);
    }

    public function refused(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => AppointmentStatus::Refused,
        ]);
    }

    public function arabic(): static
    {
        return $this->state(fn (array $attributes): array => [
            'locale' => 'ar',
        ]);
    }
}
