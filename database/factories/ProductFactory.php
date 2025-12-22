<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = [
            ['name' => 'Web Development', 'unit' => 'hour', 'min' => 75, 'max' => 200],
            ['name' => 'UI/UX Design', 'unit' => 'hour', 'min' => 65, 'max' => 150],
            ['name' => 'Consulting', 'unit' => 'hour', 'min' => 100, 'max' => 300],
            ['name' => 'Website Hosting', 'unit' => 'month', 'min' => 25, 'max' => 100],
            ['name' => 'Logo Design', 'unit' => 'project', 'min' => 500, 'max' => 2000],
            ['name' => 'SEO Optimization', 'unit' => 'month', 'min' => 200, 'max' => 1000],
        ];

        $product = fake()->randomElement($product);

        return [
            'team_id' => Team::factory(),
            'name' => $product['name'],
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, $product['min'], $product['max']),
            'unit' => $product['unit'],
            'is_active' => true,
        ];
    }

    public function ForTeam(Team $team):self
    {
        return $this->state(fn() => ['team_id' => $team->id]);
    }

    public function inactive(): self
    {
        return $this->state(fn() => ['is_active' => false]);
    }
}
