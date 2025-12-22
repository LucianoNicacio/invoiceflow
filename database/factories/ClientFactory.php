<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'company' => fake()->optional(60)->company(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->format('stateAbbr'),
            'postal_code' => fake()->postcode(),
            'country' => 'US',
            'notes' => fake()->optional(30)->sentence(),
        ];
    }

    /**
     * For a specific team.
     */
    public
    function forTeam(Team $team): self
    {
        return $this->state(fn() => ['team_id' => $team->id]);
    }
}
