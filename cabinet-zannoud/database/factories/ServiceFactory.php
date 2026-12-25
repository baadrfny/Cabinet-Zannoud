<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(2, true);

        return [
            'slug' => str($title)->slug()->toString(),
            'title_fr' => ucfirst($title),
            'title_ar' => 'خدمة '.fake()->unique()->numberBetween(1, 9999),
            'description_fr' => fake()->sentence(12),
            'description_ar' => 'وصف الخدمة الطبية المقدمة في العيادة.',
            'icon' => fake()->randomElement(['stethoscope', 'kidney', 'shield', 'droplet', 'scan', 'activity']),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
