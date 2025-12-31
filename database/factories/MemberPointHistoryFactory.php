<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MemberPointHistory>
 */
class MemberPointHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
			'member_point_id' => \App\Models\MemberPoint::factory(),
			'points' => fake()->numberBetween(1, 200),
			'type' => fake()->randomElement(['add', 'redeem', 'expire']),
			'description' => fake()->sentence(),
        ];
    }
}
