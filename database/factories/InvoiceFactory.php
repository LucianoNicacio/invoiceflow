<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $issueDate = fake()->dateTimeBetween('-2 months', 'now');
        $dueDate = (clone $issueDate)->modify('+30 days');

        return [
            'team_id' => Team::factory(),
            'client_id' => Client::factory(),
            'status' => Invoice::STATUS_DRAFT,
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'subtotal' => 0,
            'tax_rate' => fake()->randomElement(['0', '7', '8.25', '10']),
            'tax_amount' => 0,
            'total' => 0,
            'notes' => fake()->optional(50)->sentence(),
        ];
    }

    public function forTeam(Team $team, Client $client): self
    {
        return $this->state([
            'team_id' => $team->id,
            'client_id' => $client->id,
        ]);
    }

    public function sent(): self
    {
        return $this->state(fn() => [
            'status' => Invoice::STATUS_SENT,
            'sent_at' => now(),
        ]);
    }

    public function paid(): self
    {
        return $this->state(fn() => [
            'status' => Invoice::STATUS_PAID,
            'sent_at' => now()->subDays(10),
            'paid_at' => now(),
        ]);
    }

    public function overdue(): self
    {
        return $this->state(fn() => [
            'status' => Invoice::STATUS_OVERDUE,
            'issue_date' => now()->subDays(45),
            'due_date' => now()->subDays(15),
            'sent_at' => now()->subDays(45),
        ]);
    }
}
